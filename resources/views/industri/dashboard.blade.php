@extends('layouts.app')

@section('title', 'Industri Dashboard')
@section('page-title', 'Dashboard Pembimbing Industri')

@section('content')
<div class="space-y-8 animate-fade-in">

    <!-- Industry Profile banner -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white rounded-3xl p-6 shadow-md relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/10 to-transparent"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-blue-500 flex items-center justify-center text-3xl font-bold text-white shadow-lg shadow-blue-500/20">
                    {{ substr($industri->nama_perusahaan, 0, 1) }}
                </div>
                <div>
                    <h3 class="text-xl font-bold">{{ $industri->nama_perusahaan }}</h3>
                    <p class="text-sm text-slate-400">Pembimbing Lapangan: {{ $industri->nama_pembimbing }}</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 gap-1 text-xs sm:text-sm text-slate-300">
                <span class="text-slate-500 block text-[10px] uppercase font-bold tracking-wider">Alamat Perusahaan</span>
                <span class="font-semibold text-white">{{ $industri->alamat ?? '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Active Interns & Pending Actions Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Interns List -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-6">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-users text-primary"></i>
                <span>Siswa PKL Binaan Anda</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse($siswas as $s)
                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl flex justify-between items-center hover:shadow-sm transition-all">
                        <div>
                            <h4 class="font-bold text-slate-800">{{ $s->nama }}</h4>
                            <p class="text-xs text-slate-400">NISN: {{ $s->nisn }} | {{ $s->kelasPkl->nama_kelas ?? 'Unset' }}</p>
                            
                            @if($s->penilaian && $s->penilaian->rata_rata_industri)
                                <div class="mt-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600">
                                        Nilai Rata-rata: {{ $s->penilaian->rata_rata_industri }}
                                    </span>
                                </div>
                            @else
                                <div class="mt-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-warning">
                                        Belum Dinilai
                                    </span>
                                </div>
                            @endif
                        </div>

                        <a href="{{ route('industri.siswa.show', $s->id) }}" class="p-2.5 bg-white border border-slate-200 text-slate-600 hover:text-primary hover:border-primary rounded-xl shadow-sm transition-all text-xs">
                            <i class="fa-solid fa-eye mr-1"></i>
                            <span>Detail</span>
                        </a>
                    </div>
                @empty
                    <div class="col-span-2 p-6 text-center text-slate-400">Belum ada siswa yang ditempatkan di perusahaan Anda.</div>
                @endforelse
            </div>
        </div>

        <!-- Pending Permissions Panel -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-6 h-fit">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-envelope-open-text text-warning"></i>
                <span>Pengajuan Izin Siswa</span>
            </h3>

            <div class="space-y-4">
                @forelse($pendingIzin as $izin)
                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-800 text-xs">{{ $izin->siswa->nama }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $izin->jenis_izin === 'sakit' ? 'bg-rose-50 text-danger' : 'bg-blue-50 text-blue-600' }}">
                                {{ $izin->jenis_izin }}
                            </span>
                        </div>
                        
                        <p class="text-xs text-slate-600 italic">"{{ $izin->alasan }}"</p>
                        
                        @if($izin->surat_dokter)
                            <a href="/{{ $izin->surat_dokter }}" target="_blank" class="text-[10px] text-blue-500 hover:underline font-semibold block">
                                <i class="fa-solid fa-file-medical mr-1"></i>Lihat Surat Dokter
                            </a>
                        @endif

                        <div class="text-[10px] text-slate-400">
                            Tanggal: {{ $izin->tanggal_mulai->translatedFormat('d M') }} s/d {{ $izin->tanggal_selesai->translatedFormat('d M Y') }}
                        </div>

                        <!-- Action Form -->
                        <form action="{{ route('industri.izin.setujui', $izin->id) }}" method="POST" class="space-y-2 pt-2 border-t border-slate-200/50">
                            @csrf
                            <input type="text" name="catatan_industri" placeholder="Tambahkan catatan (Optional)..." 
                                class="block w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 text-xs focus:ring-1 focus:ring-blue-500">
                            
                            <div class="grid grid-cols-2 gap-2">
                                <button type="submit" class="py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg text-xs transition-all">
                                    Setujui
                                </button>
                                <button type="submit" formaction="{{ route('industri.izin.tolak', $izin->id) }}" class="py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-semibold rounded-lg text-xs transition-all">
                                    Tolak
                                </button>
                            </div>
                        </form>
                    </div>
                @empty
                    <div class="text-center text-slate-400 text-xs py-4">Tidak ada pengajuan izin yang tertunda.</div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Attendance Today & Recent Journals Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Today's Attendance -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-clock-three text-primary"></i>
                    <span>Absensi Binaan Hari Ini</span>
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                            <th class="p-4 pl-6">Siswa</th>
                            <th class="p-4">Masuk</th>
                            <th class="p-4">Pulang</th>
                            <th class="p-4 pr-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                        @forelse($absensiHariIni as $log)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="p-4 pl-6 font-semibold text-slate-800">{{ $log->siswa->nama }}</td>
                                <td class="p-4 text-slate-700 font-mono">{{ $log->jam_masuk ?? '--:--' }}</td>
                                <td class="p-4 text-slate-700 font-mono">{{ $log->jam_pulang ?? '--:--' }}</td>
                                <td class="p-4 pr-6">
                                    @if($log->status_masuk === 'hadir')
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-success">Hadir</span>
                                    @elseif($log->status_masuk === 'terlambat')
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-warning">Terlambat</span>
                                    @elseif($log->status_masuk === 'sakit' || $log->status_masuk === 'izin')
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 uppercase">{{ $log->status_masuk }}</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-danger">Alpa</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-slate-400">Belum ada siswa yang melakukan absensi hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Journals -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-6 flex flex-col">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-book-open text-primary"></i>
                <span>Jurnal Harian Terbaru Siswa</span>
            </h3>

            <div class="space-y-4 flex-1">
                @forelse($recentJurnal as $jr)
                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-800">{{ $jr->siswa->nama }}</span>
                            <span class="text-slate-400">{{ $jr->tanggal->translatedFormat('d M Y') }}</span>
                        </div>
                        <p class="text-xs text-slate-700 leading-relaxed">{{ Str::limit($jr->aktivitas, 120) }}</p>
                    </div>
                @empty
                    <div class="text-center text-slate-400 py-6">Belum ada jurnal baru.</div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
