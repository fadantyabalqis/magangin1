<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\Jurnal;
use App\Models\Izin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $siswa = Siswa::with(['kelasPkl', 'guru', 'industri', 'lokasiPkl', 'periodePkl', 'penilaian'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        $today = Carbon::today()->toDateString();
        $absensiHariIni = Absensi::where('siswa_id', $siswa->id)
            ->where('tanggal', $today)
            ->first();

        $recentAttendance = Absensi::where('siswa_id', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->take(7)
            ->get();

        $recentJurnal = Jurnal::where('siswa_id', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();

        $recentIzin = Izin::where('siswa_id', $siswa->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact(
            'siswa', 'absensiHariIni', 'recentAttendance', 'recentJurnal', 'recentIzin'
        ));
    }

    public function absensiMasuk(Request $request)
    {
        $user = Auth::user();
        $siswa = Siswa::with('lokasiPkl')->where('user_id', $user->id)->firstOrFail();
        $today = Carbon::today()->toDateString();

        // Check if already checked in today
        $existing = Absensi::where('siswa_id', $siswa->id)->where('tanggal', $today)->first();
        if ($existing && $existing->jam_masuk) {
            return back()->with('error', 'Anda sudah melakukan absensi masuk hari ini.');
        }

        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'selfie' => 'required|string', // base64 string
        ]);

        if (!$siswa->lokasiPkl) {
            return back()->with('error', 'Lokasi PKL Anda belum ditentukan oleh Admin. Hubungi Admin.');
        }

        // GPS radius check using Haversine formula
        $distance = $this->haversineDistance(
            $request->latitude, $request->longitude,
            $siswa->lokasiPkl->latitude, $siswa->lokasiPkl->longitude
        );

        if ($distance > $siswa->lokasiPkl->radius_meter) {
            return back()->with('error', 'Anda berada di luar area absensi. Jarak Anda: ' . round($distance) . 'm. Radius diizinkan: ' . $siswa->lokasiPkl->radius_meter . 'm.');
        }

        // Process base64 selfie
        $selfiePath = $this->saveBase64Image($request->selfie, 'uploads/selfies/');

        $currentTime = Carbon::now()->toTimeString();
        $scheduleTime = $siswa->jam_masuk;

        // If clock-in is past schedule, status is terlambat, else hadir
        $statusMasuk = (strtotime($currentTime) > strtotime($scheduleTime)) ? 'terlambat' : 'hadir';

        if ($existing) {
            // entry might exist due to permit (sakit/izin), update it
            $existing->update([
                'jam_masuk' => $currentTime,
                'lat_masuk' => $request->latitude,
                'lng_masuk' => $request->longitude,
                'foto_masuk' => $selfiePath,
                'status_masuk' => $statusMasuk,
            ]);
        } else {
            Absensi::create([
                'siswa_id' => $siswa->id,
                'tanggal' => $today,
                'jam_masuk' => $currentTime,
                'lat_masuk' => $request->latitude,
                'lng_masuk' => $request->longitude,
                'foto_masuk' => $selfiePath,
                'status_masuk' => $statusMasuk,
            ]);
        }

        return redirect()->route('siswa.dashboard')->with('success', 'Absensi masuk berhasil dilakukan.');
    }

    public function absensiPulang(Request $request)
    {
        $user = Auth::user();
        $siswa = Siswa::with('lokasiPkl')->where('user_id', $user->id)->firstOrFail();
        $today = Carbon::today()->toDateString();

        $absensi = Absensi::where('siswa_id', $siswa->id)->where('tanggal', $today)->first();
        if (!$absensi || !$absensi->jam_masuk) {
            return back()->with('error', 'Anda harus melakukan absensi masuk terlebih dahulu.');
        }

        if ($absensi->jam_pulang) {
            return back()->with('error', 'Anda sudah melakukan absensi pulang hari ini.');
        }

        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'selfie' => 'required|string', // base64 string
        ]);

        if (!$siswa->lokasiPkl) {
            return back()->with('error', 'Lokasi PKL Anda belum ditentukan oleh Admin. Hubungi Admin.');
        }

        // GPS radius check using Haversine formula
        $distance = $this->haversineDistance(
            $request->latitude, $request->longitude,
            $siswa->lokasiPkl->latitude, $siswa->lokasiPkl->longitude
        );

        if ($distance > $siswa->lokasiPkl->radius_meter) {
            return back()->with('error', 'Anda berada di luar area absensi. Jarak Anda: ' . round($distance) . 'm. Radius diizinkan: ' . $siswa->lokasiPkl->radius_meter . 'm.');
        }

        // Process base64 selfie
        $selfiePath = $this->saveBase64Image($request->selfie, 'uploads/selfies/');

        $currentTime = Carbon::now()->toTimeString();
        $scheduleTime = $siswa->jam_pulang;

        // If clock-out is before schedule, status is cepat_pulang, else hadir
        $statusPulang = (strtotime($currentTime) < strtotime($scheduleTime)) ? 'cepat_pulang' : 'hadir';

        $absensi->update([
            'jam_pulang' => $currentTime,
            'lat_pulang' => $request->latitude,
            'lng_pulang' => $request->longitude,
            'foto_pulang' => $selfiePath,
            'status_pulang' => $statusPulang,
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Absensi pulang berhasil dilakukan.');
    }

    public function jurnal()
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->firstOrFail();
        $jurnals = Jurnal::where('siswa_id', $siswa->id)->orderBy('tanggal', 'desc')->get();
        return view('siswa.jurnal.index', compact('jurnals'));
    }

    public function submitJurnal(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'aktivitas' => 'required|string',
            'kendala' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->firstOrFail();

        // Check if journal already exists for this date
        $exists = Jurnal::where('siswa_id', $siswa->id)->where('tanggal', $request->tanggal)->exists();
        if ($exists) {
            return back()->with('error', 'Jurnal harian untuk tanggal tersebut sudah diisi.');
        }

        Jurnal::create([
            'siswa_id' => $siswa->id,
            'tanggal' => $request->tanggal,
            'aktivitas' => $request->aktivitas,
            'kendala' => $request->kendala,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('siswa.jurnal.index')->with('success', 'Jurnal harian berhasil dicatat.');
    }

    public function izin()
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->firstOrFail();
        $izins = Izin::where('siswa_id', $siswa->id)->orderBy('created_at', 'desc')->get();
        return view('siswa.izin.index', compact('izins'));
    }

    public function submitIzin(Request $request)
    {
        $request->validate([
            'jenis_izin' => 'required|in:sakit,izin',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required_if:jenis_izin,izin|nullable|string',
            'surat_dokter' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->firstOrFail();

        $suratPath = null;
        if ($request->hasFile('surat_dokter')) {
            $file = $request->file('surat_dokter');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/surat_dokter/'), $filename);
            $suratPath = 'uploads/surat_dokter/' . $filename;
        }

        Izin::create([
            'siswa_id' => $siswa->id,
            'jenis_izin' => $request->jenis_izin,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alasan' => $request->alasan,
            'surat_dokter' => $suratPath,
            'status' => 'menunggu',
        ]);

        return redirect()->route('siswa.izin.index')->with('success', 'Pengajuan izin berhasil dikirim.');
    }

    public function profil()
    {
        $user = Auth::user();
        $siswa = Siswa::with(['kelasPkl', 'guru', 'industri', 'periodePkl'])->where('user_id', $user->id)->firstOrFail();
        return view('siswa.profil', compact('siswa'));
    }

    // ==========================================
    // HELPERS
    // ==========================================
    private function haversineDistance($latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo)
    {
        $earthRadius = 6371000; // Earth radius in meters
        
        // convert from degrees to radians
        $latFrom = deg2rad($latitudeFrom);
        $lonFrom = deg2rad($longitudeFrom);
        $latTo = deg2rad($latitudeTo);
        $lonTo = deg2rad($longitudeTo);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
          cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
          
        return $angle * $earthRadius;
    }

    private function saveBase64Image($base64String, $directory)
    {
        // Decode base64
        $image_parts = explode(";base64,", $base64String);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1] ?? 'jpeg';
        $image_base64 = base64_decode($image_parts[1]);
        
        $filename = uniqid() . '.' . $image_type;
        $path = public_path($directory);
        
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true, true);
        }
        
        file_put_contents($path . $filename, $image_base64);
        
        return $directory . $filename;
    }
}
