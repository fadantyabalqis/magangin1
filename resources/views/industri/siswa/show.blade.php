@extends('layouts.app')

@section('title', 'Detail Siswa PKL')
@section('page-title', 'Detail & Evaluasi Siswa Binaan')

@section('content')
<div class="space-y-8 animate-fade-in">
    <!-- Back Navigation & Student Title -->
    <div class="flex items-center justify-between">
        <a href="{{ route('industri.dashboard') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-700 font-semibold text-sm">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Dashboard</span>
        </a>
        <span class="text-xs text-slate-400">ID Siswa: #{{ $siswa->id }}</span>
    </div>

    <!-- Student Info Summary -->
    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-blue-50 text-primary font-bold text-2xl flex items-center justify-center">
                {{ substr($siswa->nama, 0, 1) }}
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-800">{{ $siswa->nama }}</h3>
                <p class="text-xs text-slate-400">NISN: {{ $siswa->nisn }} | Kelas: {{ $siswa->kelasPkl->nama_kelas ?? '-' }}</p>
            </div>
        </div>

        <div class="flex items-center gap-6 text-sm">
            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Nomor HP Siswa</span>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siswa->no_hp) }}" target="_blank" class="font-semibold text-emerald-600 hover:text-emerald-800 flex items-center gap-1 mt-0.5">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>{{ $siswa->no_hp }}</span>
                </a>
            </div>
            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Guru Pembimbing</span>
                <span class="font-semibold text-slate-700 block mt-0.5">{{ $siswa->guru->nama ?? 'Belum Diplot' }}</span>
            </div>
        </div>
    </div>

    <!-- Grading and Disciplinary Form Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Corporate Grading Form -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
            <div>
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-star text-primary"></i>
                    <span>Form Penilaian Industri</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Masukkan nilai dari skala 0 s/d 100. Rata-rata akan dihitung otomatis oleh sistem.</p>
            </div>

            <form action="{{ route('industri.siswa.nilai', $siswa->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="nilai_disiplin_industri" class="block text-xs font-semibold text-slate-700 mb-1">Disiplin</label>
                        <input type="number" name="nilai_disiplin_industri" id="nilai_disiplin_industri" required min="0" max="100" 
                            value="{{ $siswa->penilaian->nilai_disiplin_industri ?? '' }}" placeholder="0-100"
                            class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="nilai_kerjasama_industri" class="block text-xs font-semibold text-slate-700 mb-1">Kerja Sama</label>
                        <input type="number" name="nilai_kerjasama_industri" id="nilai_kerjasama_industri" required min="0" max="100" 
                            value="{{ $siswa->penilaian->nilai_kerjasama_industri ?? '' }}" placeholder="0-100"
                            class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-1 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="nilai_tanggung_jawab_industri" class="block text-xs font-semibold text-slate-700 mb-1">Tanggung Jawab</label>
                        <input type="number" name="nilai_tanggung_jawab_industri" id="nilai_tanggung_jawab_industri" required min="0" max="100" 
                            value="{{ $siswa->penilaian->nilai_tanggung_jawab_industri ?? '' }}" placeholder="0-100"
                            class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="nilai_komunikasi_industri" class="block text-xs font-semibold text-slate-700 mb-1">Komunikasi</label>
                        <input type="number" name="nilai_komunikasi_industri" id="nilai_komunikasi_industri" required min="0" max="100" 
                            value="{{ $siswa->penilaian->nilai_komunikasi_industri ?? '' }}" placeholder="0-100"
                            class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-1 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label for="nilai_keterampilan_industri" class="block text-xs font-semibold text-slate-700 mb-1">Keterampilan Kerja</label>
                    <input type="number" name="nilai_keterampilan_industri" id="nilai_keterampilan_industri" required min="0" max="100" 
                        value="{{ $siswa->penilaian->nilai_keterampilan_industri ?? '' }}" placeholder="0-100"
                        class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-1 focus:ring-blue-500">
                </div>

                @if($siswa->penilaian && $siswa->penilaian->rata_rata_industri)
                    <div class="p-4 bg-blue-50 border border-blue-100 rounded-2xl flex items-center justify-between text-blue-900">
                        <span class="text-xs font-semibold">Rata-rata Nilai Industri Terkini:</span>
                        <span class="text-lg font-extrabold">{{ $siswa->penilaian->rata_rata_industri }}</span>
                    </div>
                @endif

                <button type="submit" class="w-full py-3 bg-primary hover:bg-blue-600 text-white font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-save"></i>
                    <span>Simpan & Hitung Rata-rata</span>
                </button>
            </form>
        </div>

        <!-- Disciplinary Violations Form -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6 h-fit">
            <div>
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-danger"></i>
                    <span>Form Laporan Pelanggaran</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Laporan pelanggaran yang dikirimkan di sini akan otomatis terlihat oleh Guru Pembimbing di sekolah.</p>
            </div>

            <form action="{{ route('industri.siswa.laporan', $siswa->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="laporan_tanggal" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" id="laporan_tanggal" required value="{{ date('Y-m-d') }}"
                            class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="jenis_pelanggaran" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Pelanggaran</label>
                        <input type="text" name="jenis_pelanggaran" id="jenis_pelanggaran" required placeholder="Contoh: Keterlambatan"
                            class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-1 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label for="laporan_deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Kejadian</label>
                    <textarea name="deskripsi" id="laporan_deskripsi" rows="3" required placeholder="Jelaskan detail pelanggaran..."
                        class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-1 focus:ring-blue-500"></textarea>
                </div>

                <div>
                    <label for="status_tindak_lanjut" class="block text-xs font-semibold text-slate-700 mb-1">Status Tindak Lanjut</label>
                    <select name="status_tindak_lanjut" id="status_tindak_lanjut" required
                        class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-1 focus:ring-blue-500">
                        <option value="menunggu">Menunggu</option>
                        <option value="proses">Dalam Proses Pembinaan</option>
                        <option value="selesai">Selesai / Damai</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Kirim Laporan Pelanggaran</span>
                </button>
            </form>
        </div>

    </div>

    <!-- Tabs for Attendance History & Journal Logs -->
    <div class="grid grid-cols-1 gap-8">
        
        <!-- Attendance History with Selfies -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-primary"></i>
                    <span>Riwayat Absensi Lengkap Siswa</span>
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                            <th class="p-4 pl-6">Tanggal</th>
                            <th class="p-4">Jam Masuk</th>
                            <th class="p-4">Jam Pulang</th>
                            <th class="p-4">Foto Selfie</th>
                            <th class="p-4">Lokasi GPS</th>
                            <th class="p-4 pr-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                        @forelse($absensis as $log)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="p-4 pl-6 font-semibold text-slate-800">{{ $log->tanggal->translatedFormat('d F Y') }}</td>
                                <td class="p-4 text-slate-700 font-mono text-xs">{{ $log->jam_masuk ?? '--:--' }}</td>
                                <td class="p-4 text-slate-700 font-mono text-xs">{{ $log->jam_pulang ?? '--:--' }}</td>
                                <td class="p-4">
                                    <div class="flex gap-2">
                                        @if($log->foto_masuk)
                                            <a href="/{{ $log->foto_masuk }}" target="_blank" class="w-9 h-9 rounded-lg overflow-hidden border border-slate-200 block shadow-sm hover:scale-105 transition-transform">
                                                <img src="/{{ $log->foto_masuk }}" alt="Selfie Masuk" class="w-full h-full object-cover">
                                            </a>
                                        @endif
                                        @if($log->foto_pulang)
                                            <a href="/{{ $log->foto_pulang }}" target="_blank" class="w-9 h-9 rounded-lg overflow-hidden border border-slate-200 block shadow-sm hover:scale-105 transition-transform">
                                                <img src="/{{ $log->foto_pulang }}" alt="Selfie Pulang" class="w-full h-full object-cover">
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-4 text-xs">
                                    @if($log->lat_masuk && $log->lng_masuk)
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ $log->lat_masuk }},{{ $log->lng_masuk }}" target="_blank" class="inline-flex items-center gap-1 text-blue-600 hover:underline">
                                            <i class="fa-solid fa-map-pin"></i>
                                            <span>Lihat Peta</span>
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="p-4 pr-6">
                                    @if($log->status_masuk === 'hadir')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-success">Hadir</span>
                                    @elseif($log->status_masuk === 'terlambat')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-warning">Terlambat</span>
                                    @elseif($log->status_masuk === 'sakit' || $log->status_masuk === 'izin')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 uppercase">{{ $log->status_masuk }}</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-danger">Alpa</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-slate-400">Belum ada riwayat absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Student Journals Feed -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-book-open text-primary"></i>
                <span>Jurnal Kerja Harian Siswa</span>
            </h3>

            <div class="space-y-4">
                @forelse($jurnals as $jr)
                    <div class="p-5 bg-slate-50 border border-slate-100 rounded-2xl space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold px-2.5 py-1 bg-white border border-slate-200 text-slate-600 rounded-lg">
                                {{ $jr->tanggal->translatedFormat('d F Y') }}
                            </span>
                        </div>
                        
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Aktivitas</span>
                            <p class="text-sm text-slate-800 font-medium leading-relaxed mt-0.5">{{ $jr->aktivitas }}</p>
                        </div>
                        
                        @if($jr->kendala)
                            <div>
                                <span class="text-[10px] text-rose-500 font-bold uppercase tracking-wider block">Kendala</span>
                                <p class="text-xs text-rose-700 mt-0.5">{{ $jr->kendala }}</p>
                            </div>
                        @endif

                        @if($jr->catatan)
                            <div class="p-3 bg-blue-50/50 border border-blue-100/50 rounded-xl">
                                <span class="text-[10px] text-blue-600 font-bold block uppercase tracking-wider">Catatan Anda</span>
                                <p class="text-xs text-blue-800 italic mt-0.5">"{{ $jr->catatan }}"</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center text-slate-400 py-4">Belum ada jurnal yang ditulis.</div>
                @endforelse
            </div>
        </div>

        <!-- Disciplinary Violations History -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-flag text-danger"></i>
                <span>Riwayat Laporan Pelanggaran</span>
            </h3>

            <div class="space-y-4">
                @forelse($laporans as $lap)
                    <div class="p-5 bg-slate-50 border border-slate-100 rounded-2xl flex justify-between items-start gap-4">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-lg bg-rose-50 text-danger border border-rose-100">
                                    {{ $lap->jenis_pelanggaran }}
                                </span>
                                <span class="text-xs text-slate-500 font-semibold">{{ $lap->tanggal->translatedFormat('d F Y') }}</span>
                            </div>
                            <p class="text-sm text-slate-700 leading-relaxed font-semibold">{{ $lap->deskripsi }}</p>
                        </div>

                        <div>
                            @if($lap->status_tindak_lanjut === 'menunggu')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-warning">Menunggu</span>
                            @elseif($lap->status_tindak_lanjut === 'proses')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600">Proses Pembinaan</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-success">Selesai</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center text-slate-400 py-4">Belum ada catatan pelanggaran disiplin.</div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
