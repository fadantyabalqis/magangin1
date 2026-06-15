@extends('layouts.app')

@section('title', 'Siswa Dashboard')
@section('page-title', 'Dashboard Monitoring PKL')

@section('content')
<div class="space-y-8 animate-fade-in">

    <!-- Siswa Profile Penempatan Overview -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white rounded-3xl p-6 shadow-md relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/10 to-transparent"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-blue-500 flex items-center justify-center text-3xl font-bold text-white shadow-lg shadow-blue-500/20">
                    {{ substr($siswa->nama, 0, 1) }}
                </div>
                <div>
                    <h3 class="text-xl font-bold">{{ $siswa->nama }}</h3>
                    <p class="text-sm text-slate-400">NISN: {{ $siswa->nisn }} | Kelas: {{ $siswa->kelasPkl->nama_kelas ?? 'Unassigned' }}</p>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-x-8 gap-y-2 text-xs sm:text-sm text-slate-300 border-t border-slate-700/50 md:border-t-0 pt-4 md:pt-0">
                <div>
                    <span class="text-slate-500 block text-[10px] uppercase font-bold tracking-wider">Perusahaan</span>
                    <span class="font-semibold text-white">{{ $siswa->industri->nama_perusahaan ?? 'Belum Ditempatkan' }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block text-[10px] uppercase font-bold tracking-wider">Pembimbing Sekolah</span>
                    <span class="font-semibold text-white">{{ $siswa->guru->nama ?? 'Belum Diplot' }}</span>
                </div>
            </div>
        </div>
    </div>

    @if(!$siswa->industri_id || !$siswa->lokasi_pkl_id)
        <!-- Warn if unassigned -->
        <div class="bg-amber-50 border-l-4 border-warning p-6 rounded-2xl shadow-sm text-amber-800">
            <div class="flex gap-4">
                <div class="text-2xl text-warning">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <h4 class="font-bold text-base">Penempatan Belum Siap</h4>
                    <p class="text-sm mt-1">Anda belum ditempatkan di mitra industri atau lokasi absensi GPS Anda belum diatur oleh Administrator. Silakan hubungi koordinator PKL sekolah untuk melakukan mapping.</p>
                </div>
            </div>
        </div>
    @else
        <!-- Check-in / Out Console Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Attendance Action Panel -->
            <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-800 mb-2 flex items-center gap-2">
                        <i class="fa-solid fa-camera text-primary"></i>
                        <span>Console Presensi Harian</span>
                    </h3>
                    <p class="text-xs text-slate-400 mb-6">Pastikan Anda berada di area radius PKL dan memberikan akses kamera serta lokasi (GPS) pada browser Anda.</p>
                    
                    @if($absensiHariIni && $absensiHariIni->jam_masuk && $absensiHariIni->jam_pulang)
                        <!-- Completed Attendance State -->
                        <div class="bg-emerald-50 border border-emerald-100 p-8 rounded-2xl text-center space-y-4">
                            <div class="w-16 h-16 rounded-full bg-emerald-100 text-success mx-auto flex items-center justify-center text-3xl">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <h4 class="text-lg font-bold text-emerald-950">Presensi Hari Ini Lengkap!</h4>
                            <p class="text-sm text-emerald-800">Anda telah berhasil melakukan absensi masuk dan pulang untuk hari ini. Selamat beristirahat!</p>
                            
                            <div class="flex justify-center gap-6 pt-4 text-xs font-semibold">
                                <div class="text-center">
                                    <span class="text-slate-400 block mb-1">JAM MASUK</span>
                                    <span class="px-3 py-1 bg-white rounded-lg border border-slate-200 text-slate-700 font-mono text-sm">{{ substr($absensiHariIni->jam_masuk, 0, 5) }}</span>
                                </div>
                                <div class="text-center">
                                    <span class="text-slate-400 block mb-1">JAM PULANG</span>
                                    <span class="px-3 py-1 bg-white rounded-lg border border-slate-200 text-slate-700 font-mono text-sm">{{ substr($absensiHariIni->jam_pulang, 0, 5) }}</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Camera capture console -->
                        <div class="space-y-4">
                            <div class="relative max-w-md mx-auto aspect-video rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 shadow-inner">
                                <video id="webcam" autoplay playsinline class="w-full h-full object-cover scale-x-[-1]"></video>
                                <canvas id="photo-canvas" class="hidden"></canvas>
                                
                                <div class="absolute bottom-4 left-4 bg-slate-950/80 backdrop-blur-md px-3 py-1.5 rounded-lg text-[10px] text-white flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-success animate-ping"></span>
                                    <span id="gps-status-text">Mencari Koordinat GPS...</span>
                                </div>
                            </div>

                            @php
                                $isClockIn = !($absensiHariIni && $absensiHariIni->jam_masuk);
                                $targetRoute = $isClockIn ? route('siswa.absensi.masuk') : route('siswa.absensi.pulang');
                            @endphp

                            <form id="attendance-form" action="{{ $targetRoute }}" method="POST" class="max-w-md mx-auto space-y-4">
                                @csrf
                                <input type="hidden" name="latitude" id="lat-input">
                                <input type="hidden" name="longitude" id="lng-input">
                                <input type="hidden" name="selfie" id="selfie-data">

                                <button type="submit" id="submit-btn" disabled
                                    class="w-full py-3.5 bg-primary hover:bg-blue-600 active:bg-blue-700 disabled:bg-slate-200 disabled:text-slate-400 text-white font-bold rounded-2xl shadow-lg shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-fingerprint"></i>
                                    <span>Lakukan Absen {{ $isClockIn ? 'Masuk' : 'Pulang' }}</span>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-2">
                    <span class="flex items-center gap-1">
                        <i class="fa-solid fa-street-view text-primary"></i>
                        <span>Jadwal Anda: <strong>{{ substr($siswa->jam_masuk, 0, 5) }} - {{ substr($siswa->jam_pulang, 0, 5) }}</strong></span>
                    </span>
                    <span class="flex items-center gap-1">
                        <i class="fa-solid fa-crosshairs text-success"></i>
                        <span>Radius Diizinkan: <strong>{{ $siswa->lokasiPkl->radius_meter }} Meter</strong></span>
                    </span>
                </div>
            </div>

            <!-- Side Cards (Mitra & Pembimbing Profiles) -->
            <div class="space-y-6">
                <!-- Company Info -->
                <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                    <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider text-slate-400">Detail Tempat PKL</h4>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-primary flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <div>
                            <h5 class="font-bold text-slate-800">{{ $siswa->industri->nama_perusahaan }}</h5>
                            <p class="text-xs text-slate-400 mt-0.5">Pembimbing: {{ $siswa->industri->nama_pembimbing }}</p>
                            
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siswa->industri->no_hp_pembimbing) }}" target="_blank" class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-800 font-semibold text-xs mt-2">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span>{{ $siswa->industri->no_hp_pembimbing }}</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Teacher Info -->
                <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                    <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider text-slate-400">Guru Pembimbing</h4>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div>
                            <h5 class="font-bold text-slate-800">{{ $siswa->guru->nama }}</h5>
                            <p class="text-xs text-slate-400 mt-0.5">NIP: {{ $siswa->guru->nip ?? '-' }}</p>
                            
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siswa->guru->no_hp) }}" target="_blank" class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-800 font-semibold text-xs mt-2">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span>{{ $siswa->guru->no_hp }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Recent Logs Table -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden mt-8">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-history text-primary"></i>
                    <span>Riwayat Presensi Mingguan Anda</span>
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                            <th class="p-4 pl-6">Tanggal</th>
                            <th class="p-4">Jam Masuk</th>
                            <th class="p-4">Jam Pulang</th>
                            <th class="p-4">Status Masuk</th>
                            <th class="p-4 pr-6">Status Pulang</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                        @forelse($recentAttendance as $log)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="p-4 pl-6 font-medium text-slate-800">{{ $log->tanggal->translatedFormat('d F Y') }}</td>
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
                                <td class="p-4 pr-6">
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
                                <td colspan="5" class="p-6 text-center text-slate-400">Belum ada riwayat absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<!-- Webcam and Geolocation script -->
@if($siswa->industri_id && $siswa->lokasi_pkl_id && (!($absensiHariIni && $absensiHariIni->jam_masuk && $absensiHariIni->jam_pulang)))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('photo-canvas');
        const selfieInput = document.getElementById('selfie-data');
        const latInput = document.getElementById('lat-input');
        const lngInput = document.getElementById('lng-input');
        const gpsStatusText = document.getElementById('gps-status-text');
        const submitBtn = document.getElementById('submit-btn');
        const form = document.getElementById('attendance-form');

        // Start Webcam
        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } })
                .then(function (stream) {
                    video.srcObject = stream;
                })
                .catch(function (error) {
                    console.error("Kamera tidak dapat diakses: ", error);
                    alert("Aplikasi memerlukan akses kamera untuk melakukan absensi selfie.");
                });
        } else {
            alert("Browser Anda tidak mendukung akses kamera.");
        }

        // Fetch location immediately to enable button
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    latInput.value = position.coords.latitude;
                    lngInput.value = position.coords.longitude;
                    gpsStatusText.innerText = "GPS Terkunci (" + position.coords.latitude.toFixed(4) + ", " + position.coords.longitude.toFixed(4) + ")";
                    gpsStatusText.parentElement.classList.remove('bg-slate-950/80');
                    gpsStatusText.parentElement.classList.add('bg-emerald-950/95');
                    submitBtn.removeAttribute('disabled');
                },
                function (error) {
                    console.error("GPS error: ", error);
                    gpsStatusText.innerText = "GPS Error! Aktifkan lokasi.";
                    gpsStatusText.parentElement.classList.remove('bg-slate-950/80');
                    gpsStatusText.parentElement.classList.add('bg-rose-950/95');
                    alert("Aplikasi memerlukan koordinat lokasi Anda. Silakan aktifkan GPS dan refresh halaman.");
                },
                { enableHighAccuracy: true }
            );
        } else {
            alert("Browser Anda tidak mendukung geolokasi GPS.");
        }

        // Form submission capture photo
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            
            // Capture video image to canvas
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            // Convert to base64
            const dataUrl = canvas.toDataURL('image/jpeg');
            selfieInput.value = dataUrl;
            
            // Submit form
            form.submit();
        });
    });
</script>
@endif
@endsection
