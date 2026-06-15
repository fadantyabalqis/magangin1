<?php

namespace App\Http\Controllers;

use App\Models\Industri;
use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\Izin;
use App\Models\Jurnal;
use App\Models\LaporanIndustri;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class IndustriController extends Controller
{
    private function getIndustri()
    {
        $user = Auth::user();
        return Industri::where('user_id', $user->id)->firstOrFail();
    }

    public function dashboard()
    {
        $industri = $this->getIndustri();
        
        $siswas = Siswa::with(['kelasPkl', 'penilaian'])
            ->where('industri_id', $industri->id)
            ->get();
            
        $siswaIds = $siswas->pluck('id')->toArray();
        $today = Carbon::today()->toDateString();

        $absensiHariIni = Absensi::with('siswa')
            ->whereIn('siswa_id', $siswaIds)
            ->where('tanggal', $today)
            ->get();

        $recentJurnal = Jurnal::with('siswa')
            ->whereIn('siswa_id', $siswaIds)
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();

        $pendingIzin = Izin::with('siswa')
            ->whereIn('siswa_id', $siswaIds)
            ->where('status', 'menunggu')
            ->get();

        return view('industri.dashboard', compact(
            'industri', 'siswas', 'absensiHariIni', 'recentJurnal', 'pendingIzin'
        ));
    }

    public function showSiswa($id)
    {
        $industri = $this->getIndustri();
        $siswa = Siswa::with(['kelasPkl', 'guru', 'penilaian'])
            ->where('industri_id', $industri->id)
            ->where('id', $id)
            ->firstOrFail();

        $absensis = Absensi::where('siswa_id', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        $jurnals = Jurnal::where('siswa_id', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        $laporans = LaporanIndustri::where('siswa_id', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('industri.siswa.show', compact(
            'siswa', 'absensis', 'jurnals', 'laporans'
        ));
    }

    public function submitPenilaian(Request $request, $id)
    {
        $industri = $this->getIndustri();
        $siswa = Siswa::where('industri_id', $industri->id)->where('id', $id)->firstOrFail();

        $request->validate([
            'nilai_disiplin_industri' => 'required|integer|between:0,100',
            'nilai_kerjasama_industri' => 'required|integer|between:0,100',
            'nilai_tanggung_jawab_industri' => 'required|integer|between:0,100',
            'nilai_komunikasi_industri' => 'required|integer|between:0,100',
            'nilai_keterampilan_industri' => 'required|integer|between:0,100',
        ]);

        $sum = $request->nilai_disiplin_industri +
               $request->nilai_kerjasama_industri +
               $request->nilai_tanggung_jawab_industri +
               $request->nilai_komunikasi_industri +
               $request->nilai_keterampilan_industri;
        
        $rataRata = $sum / 5;

        Penilaian::updateOrCreate(
            ['siswa_id' => $siswa->id],
            [
                'nilai_disiplin_industri' => $request->nilai_disiplin_industri,
                'nilai_kerjasama_industri' => $request->nilai_kerjasama_industri,
                'nilai_tanggung_jawab_industri' => $request->nilai_tanggung_jawab_industri,
                'nilai_komunikasi_industri' => $request->nilai_komunikasi_industri,
                'nilai_keterampilan_industri' => $request->nilai_keterampilan_industri,
                'rata_rata_industri' => $rataRata,
            ]
        );

        return back()->with('success', 'Penilaian siswa berhasil disimpan.');
    }

    public function submitLaporan(Request $request, $id)
    {
        $industri = $this->getIndustri();
        $siswa = Siswa::where('industri_id', $industri->id)->where('id', $id)->firstOrFail();

        $request->validate([
            'tanggal' => 'required|date',
            'jenis_pelanggaran' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status_tindak_lanjut' => 'required|in:menunggu,proses,selesai',
        ]);

        LaporanIndustri::create([
            'industri_id' => $industri->id,
            'siswa_id' => $siswa->id,
            'tanggal' => $request->tanggal,
            'jenis_pelanggaran' => $request->jenis_pelanggaran,
            'deskripsi' => $request->deskripsi,
            'status_tindak_lanjut' => $request->status_tindak_lanjut,
        ]);

        return back()->with('success', 'Laporan pelanggaran siswa berhasil dikirim.');
    }

    public function setujuiIzin(Request $request, $id)
    {
        $industri = $this->getIndustri();
        $izin = Izin::findOrFail($id);
        
        // Ensure this student belongs to this industry
        $siswa = Siswa::where('id', $izin->siswa_id)->where('industri_id', $industri->id)->firstOrFail();

        $catatan = $request->input('catatan_industri');

        $izin->update([
            'status' => 'disetujui',
            'catatan_industri' => $catatan,
        ]);

        // Automatically sync days into the attendance table
        $period = CarbonPeriod::create($izin->tanggal_mulai, $izin->tanggal_selesai);
        $status = ($izin->jenis_izin === 'sakit') ? 'sakit' : 'izin';

        foreach ($period as $date) {
            Absensi::updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'tanggal' => $date->toDateString(),
                ],
                [
                    'status_masuk' => $status,
                ]
            );
        }

        return back()->with('success', 'Pengajuan izin berhasil disetujui.');
    }

    public function tolakIzin(Request $request, $id)
    {
        $industri = $this->getIndustri();
        $izin = Izin::findOrFail($id);
        
        // Ensure this student belongs to this industry
        $siswa = Siswa::where('id', $izin->siswa_id)->where('industri_id', $industri->id)->firstOrFail();

        $catatan = $request->input('catatan_industri');

        $izin->update([
            'status' => 'ditolak',
            'catatan_industri' => $catatan,
        ]);

        return back()->with('success', 'Pengajuan izin berhasil ditolak.');
    }

    public function profil()
    {
        $industri = $this->getIndustri();
        return view('industri.profil', compact('industri'));
    }
}
