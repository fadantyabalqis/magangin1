<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Industri;
use App\Models\KelasPkl;
use App\Models\PeriodePkl;
use App\Models\LokasiPkl;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    // ==========================================
    // DASHBOARD
    // ==========================================
    public function dashboard()
    {
        $today = Carbon::today()->toDateString();
        
        $totalSiswa = Siswa::count();
        $totalIndustri = Industri::count();
        $totalGuru = Guru::count();
        
        $hadirHariIni = Absensi::where('tanggal', $today)
            ->whereIn('status_masuk', ['hadir', 'terlambat'])
            ->count();
            
        $izinHariIni = Absensi::where('tanggal', $today)
            ->whereIn('status_masuk', ['sakit', 'izin'])
            ->count();
            
        $belumAbsenHariIni = Siswa::whereDoesntHave('absensi', function ($query) use ($today) {
            $query->where('tanggal', $today);
        })->count();

        // Get some recent attendance logs for display
        $recentAttendance = Absensi::with('siswa')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSiswa', 'totalIndustri', 'totalGuru',
            'hadirHariIni', 'izinHariIni', 'belumAbsenHariIni',
            'recentAttendance'
        ));
    }

    // ==========================================
    // CRUD KELAS
    // ==========================================
    public function kelasIndex()
    {
        $kelas = KelasPkl::withCount('siswa')->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    public function kelasStore(Request $request)
    {
        $request->validate(['nama_kelas' => 'required|string|max:255']);
        KelasPkl::create($request->only('nama_kelas'));
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function kelasUpdate(Request $request, $id)
    {
        $request->validate(['nama_kelas' => 'required|string|max:255']);
        $kelas = KelasPkl::findOrFail($id);
        $kelas->update($request->only('nama_kelas'));
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function kelasDestroy($id)
    {
        $kelas = KelasPkl::findOrFail($id);
        $kelas->delete();
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }

    // ==========================================
    // CRUD PERIODE
    // ==========================================
    public function periodeIndex()
    {
        $periodes = PeriodePkl::all();
        return view('admin.periode.index', compact('periodes'));
    }

    public function periodeStore(Request $request)
    {
        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);
        PeriodePkl::create($request->all());
        return redirect()->route('admin.periode.index')->with('success', 'Periode PKL berhasil ditambahkan.');
    }

    public function periodeUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);
        $periode = PeriodePkl::findOrFail($id);
        $periode->update($request->all());
        return redirect()->route('admin.periode.index')->with('success', 'Periode PKL berhasil diperbarui.');
    }

    public function periodeDestroy($id)
    {
        $periode = PeriodePkl::findOrFail($id);
        $periode->delete();
        return redirect()->route('admin.periode.index')->with('success', 'Periode PKL berhasil dihapus.');
    }

    // ==========================================
    // CRUD LOKASI
    // ==========================================
    public function lokasiIndex()
    {
        $lokasis = LokasiPkl::all();
        return view('admin.lokasi.index', compact('lokasis'));
    }

    public function lokasiStore(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:1',
        ]);
        LokasiPkl::create($request->all());
        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi PKL berhasil ditambahkan.');
    }

    public function lokasiUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:1',
        ]);
        $lokasi = LokasiPkl::findOrFail($id);
        $lokasi->update($request->all());
        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi PKL berhasil diperbarui.');
    }

    public function lokasiDestroy($id)
    {
        $lokasi = LokasiPkl::findOrFail($id);
        $lokasi->delete();
        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi PKL berhasil dihapus.');
    }

    // ==========================================
    // CRUD GURU
    // ==========================================
    public function guruIndex()
    {
        $gurus = Guru::with('user')->get();
        return view('admin.guru.index', compact('gurus'));
    }

    public function guruStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nip' => 'nullable|string|max:50',
            'no_hp' => 'required|string|max:20',
        ]);

        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'guru',
        ]);

        Guru::create([
            'user_id' => $user->id,
            'nip' => $request->nip,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function guruUpdate(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $user = $guru->user;

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'nip' => 'nullable|string|max:50',
            'no_hp' => 'required|string|max:20',
        ]);

        $user->update([
            'name' => $request->nama,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $guru->update([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil diperbarui.');
    }

    public function guruDestroy($id)
    {
        $guru = Guru::findOrFail($id);
        $user = $guru->user;
        $guru->delete();
        $user->delete();
        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil dihapus.');
    }

    // ==========================================
    // CRUD INDUSTRI
    // ==========================================
    public function industriIndex()
    {
        $industris = Industri::with('user')->get();
        return view('admin.industri.index', compact('industris'));
    }

    public function industriStore(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pembimbing' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'no_hp_pembimbing' => 'required|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->nama_pembimbing . ' (' . $request->nama_perusahaan . ')',
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'industri',
        ]);

        Industri::create([
            'user_id' => $user->id,
            'nama_perusahaan' => $request->nama_perusahaan,
            'nama_pembimbing' => $request->nama_pembimbing,
            'no_hp_pembimbing' => $request->no_hp_pembimbing,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.industri.index')->with('success', 'Industri berhasil ditambahkan.');
    }

    public function industriUpdate(Request $request, $id)
    {
        $industri = Industri::findOrFail($id);
        $user = $industri->user;

        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pembimbing' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'no_hp_pembimbing' => 'required|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $user->update([
            'name' => $request->nama_pembimbing . ' (' . $request->nama_perusahaan . ')',
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $industri->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'nama_pembimbing' => $request->nama_pembimbing,
            'no_hp_pembimbing' => $request->no_hp_pembimbing,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.industri.index')->with('success', 'Industri berhasil diperbarui.');
    }

    public function industriDestroy($id)
    {
        $industri = Industri::findOrFail($id);
        $user = $industri->user;
        $industri->delete();
        $user->delete();
        return redirect()->route('admin.industri.index')->with('success', 'Industri berhasil dihapus.');
    }

    // ==========================================
    // CRUD SISWA
    // ==========================================
    public function siswaIndex()
    {
        $siswas = Siswa::with(['user', 'kelasPkl', 'guru', 'industri', 'periodePkl'])->get();
        return view('admin.siswa.index', compact('siswas'));
    }

    public function siswaStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nisn' => 'required|string|max:20',
            'no_hp' => 'required|string|max:20',
        ]);

        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        Siswa::create([
            'user_id' => $user->id,
            'nisn' => $request->nisn,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function siswaUpdate(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = $siswa->user;

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'nisn' => 'required|string|max:20',
            'no_hp' => 'required|string|max:20',
        ]);

        $user->update([
            'name' => $request->nama,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $siswa->update([
            'nisn' => $request->nisn,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    public function siswaDestroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = $siswa->user;
        $siswa->delete();
        $user->delete();
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }

    // ==========================================
    // ASSIGNMENTS & SCHEDULING
    // ==========================================
    public function assignments()
    {
        $siswas = Siswa::with(['kelasPkl', 'guru', 'industri', 'lokasiPkl', 'periodePkl'])->get();
        $gurus = Guru::all();
        $industris = Industri::all();
        $kelas = KelasPkl::all();
        $periodes = PeriodePkl::all();
        $lokasis = LokasiPkl::all();

        return view('admin.assignments.index', compact(
            'siswas', 'gurus', 'industris', 'kelas', 'periodes', 'lokasis'
        ));
    }

    public function updateAssignment(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'kelas_pkl_id' => 'nullable|exists:kelas_pkl,id',
            'guru_id' => 'nullable|exists:guru,id',
            'industri_id' => 'nullable|exists:industri,id',
            'lokasi_pkl_id' => 'nullable|exists:lokasi_pkl,id',
            'periode_pkl_id' => 'nullable|exists:periode_pkl,id',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i',
        ]);

        $siswa->update([
            'kelas_pkl_id' => $request->kelas_pkl_id,
            'guru_id' => $request->guru_id,
            'industri_id' => $request->industri_id,
            'lokasi_pkl_id' => $request->lokasi_pkl_id,
            'periode_pkl_id' => $request->periode_pkl_id,
            'jam_masuk' => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
        ]);

        return redirect()->route('admin.assignments.index')->with('success', 'Mapping & Jadwal siswa berhasil diperbarui.');
    }
}
