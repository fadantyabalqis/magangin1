@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Ringkasan Statistik')

@section('content')
<div class="space-y-8 animate-fade-in">
    <!-- Quick Statistics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Total Siswa Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-xl bg-blue-50 text-primary flex items-center justify-center text-2xl">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Total Siswa PKL</span>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $totalSiswa }}</h3>
            </div>
        </div>

        <!-- Total Industri Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-building"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Total Industri</span>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $totalIndustri }}</h3>
            </div>
        </div>

        <!-- Total Guru Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-user-tie"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Total Guru Pembimbing</span>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $totalGuru }}</h3>
            </div>
        </div>
    </div>

    <!-- Today's Attendance Overview -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-clock-three text-primary"></i>
            <span>Monitoring Absensi Hari Ini ({{ \Carbon\Carbon::today()->translatedFormat('d F Y') }})</span>
        </h3>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <!-- Hadir Hari Ini -->
            <div class="bg-emerald-50/50 p-5 rounded-2xl border border-emerald-100 text-center">
                <div class="w-10 h-10 rounded-full bg-emerald-100 text-success mx-auto flex items-center justify-center text-lg mb-2">
                    <i class="fa-solid fa-check"></i>
                </div>
                <span class="text-xs text-emerald-800 font-semibold block">Siswa Hadir</span>
                <h4 class="text-3xl font-extrabold text-emerald-900 mt-1">{{ $hadirHariIni }}</h4>
            </div>

            <!-- Izin Hari Ini -->
            <div class="bg-amber-50/50 p-5 rounded-2xl border border-amber-100 text-center">
                <div class="w-10 h-10 rounded-full bg-amber-100 text-warning mx-auto flex items-center justify-center text-lg mb-2">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <span class="text-xs text-amber-800 font-semibold block">Sakit & Izin</span>
                <h4 class="text-3xl font-extrabold text-amber-900 mt-1">{{ $izinHariIni }}</h4>
            </div>

            <!-- Belum Absen -->
            <div class="bg-rose-50/50 p-5 rounded-2xl border border-rose-100 text-center">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-danger mx-auto flex items-center justify-center text-lg mb-2">
                    <i class="fa-solid fa-user-xmark"></i>
                </div>
                <span class="text-xs text-rose-800 font-semibold block">Belum Absen</span>
                <h4 class="text-3xl font-extrabold text-rose-900 mt-1">{{ $belumAbsenHariIni }}</h4>
            </div>
        </div>
    </div>

    <!-- Recent Attendance Logs -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-list text-primary"></i>
                <span>Riwayat Aktivitas Absensi Terbaru</span>
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                        <th class="p-4 pl-6">Siswa</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Jam Masuk</th>
                        <th class="p-4">Jam Pulang</th>
                        <th class="p-4">Status Masuk</th>
                        <th class="p-4">Status Pulang</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                    @forelse($recentAttendance as $log)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 pl-6">
                                <div class="font-semibold text-slate-800">{{ $log->siswa->nama }}</div>
                                <div class="text-[10px] text-slate-400">NISN: {{ $log->siswa->nisn }}</div>
                            </td>
                            <td class="p-4">{{ $log->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="p-4 text-slate-800 font-mono">{{ $log->jam_masuk ?? '--:--' }}</td>
                            <td class="p-4 text-slate-800 font-mono">{{ $log->jam_pulang ?? '--:--' }}</td>
                            <td class="p-4">
                                @if($log->status_masuk === 'hadir')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-success">Hadir</span>
                                @elseif($log->status_masuk === 'terlambat')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-warning">Terlambat</span>
                                @elseif($log->status_masuk === 'sakit' || $log->status_masuk === 'izin')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 uppercase">{{ $log->status_masuk }}</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-danger">Alpa</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($log->status_pulang === 'hadir')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-success">Hadir</span>
                                @elseif($log->status_pulang === 'cepat_pulang')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-danger">Cepat Pulang</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-400">Belum ada aktivitas absensi hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
