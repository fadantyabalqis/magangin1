<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\KelasPkl;
use App\Models\Absensi;
use App\Models\Jurnal;
use App\Models\LaporanIndustri;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class GuruController extends Controller
{
    private function getGuru()
    {
        $user = Auth::user();
        return Guru::where('user_id', $user->id)->firstOrFail();
    }

    public function dashboard()
    {
        $guru = $this->getGuru();
        
        // Find all classes that have students guided by this teacher
        $kelasIds = Siswa::where('guru_id', $guru->id)->pluck('kelas_pkl_id')->unique()->toArray();
        $kelas = KelasPkl::whereIn('id', $kelasIds)->get();

        // If no students mapped yet, show all classes as default
        if (empty($kelasIds)) {
            $kelas = KelasPkl::all();
        }

        // Get recent industrial reports relating to this teacher's students
        $laporans = LaporanIndustri::with(['siswa', 'industri'])
            ->whereHas('siswa', function ($query) use ($guru) {
                $query->where('guru_id', $guru->id);
            })
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();

        return view('guru.dashboard', compact('guru', 'kelas', 'laporans'));
    }

    public function showKelas($id)
    {
        $guru = $this->getGuru();
        $kelas = KelasPkl::findOrFail($id);
        
        $siswas = Siswa::with(['industri', 'penilaian'])
            ->where('kelas_pkl_id', $kelas->id)
            ->where('guru_id', $guru->id)
            ->get();

        $today = Carbon::today()->toDateString();

        // Fetch today's attendance for these students
        $siswaIds = $siswas->pluck('id')->toArray();
        $absensiHariIni = Absensi::whereIn('siswa_id', $siswaIds)
            ->where('tanggal', $today)
            ->get()
            ->keyBy('siswa_id');

        // Fetch reports count for these students
        $laporansCount = LaporanIndustri::whereIn('siswa_id', $siswaIds)
            ->selectRaw('siswa_id, count(*) as total')
            ->groupBy('siswa_id')
            ->pluck('total', 'siswa_id');

        return view('guru.kelas.show', compact(
            'guru', 'kelas', 'siswas', 'absensiHariIni', 'laporansCount'
        ));
    }

    public function showSiswa($id)
    {
        $guru = $this->getGuru();
        $siswa = Siswa::with(['kelasPkl', 'industri', 'penilaian'])
            ->where('guru_id', $guru->id)
            ->where('id', $id)
            ->firstOrFail();

        $absensis = Absensi::where('siswa_id', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        $jurnals = Jurnal::where('siswa_id', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        $laporans = LaporanIndustri::with('industri')
            ->where('siswa_id', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('guru.siswa.show', compact(
            'siswa', 'absensis', 'jurnals', 'laporans'
        ));
    }

    public function submitPenilaian(Request $request, $id)
    {
        $guru = $this->getGuru();
        $siswa = Siswa::where('guru_id', $guru->id)->where('id', $id)->firstOrFail();

        $request->validate([
            'nilai_kedisiplinan_guru' => 'required|integer|between:0,100',
            'nilai_keaktifan_guru' => 'required|integer|between:0,100',
            'nilai_sikap_guru' => 'required|integer|between:0,100',
            'nilai_tanggung_jawab_guru' => 'required|integer|between:0,100',
        ]);

        $sum = $request->nilai_kedisiplinan_guru +
               $request->nilai_keaktifan_guru +
               $request->nilai_sikap_guru +
               $request->nilai_tanggung_jawab_guru;
        
        $rataRata = $sum / 4;

        Penilaian::updateOrCreate(
            ['siswa_id' => $siswa->id],
            [
                'nilai_kedisiplinan_guru' => $request->nilai_kedisiplinan_guru,
                'nilai_keaktifan_guru' => $request->nilai_keaktifan_guru,
                'nilai_sikap_guru' => $request->nilai_sikap_guru,
                'nilai_tanggung_jawab_guru' => $request->nilai_tanggung_jawab_guru,
                'rata_rata_guru' => $rataRata,
            ]
        );

        return back()->with('success', 'Penilaian guru berhasil disimpan.');
    }

    public function profil()
    {
        $guru = $this->getGuru();
        return view('guru.profil', compact('guru'));
    }
}
