@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Detail Profil & Kontak')

@section('content')
<div class="max-w-3xl mx-auto space-y-8 animate-fade-in">
    <!-- Main Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <!-- Banner Header -->
        <div class="h-32 bg-slate-900 relative">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/30 to-transparent"></div>
        </div>
        
        <!-- Profile Picture & Names -->
        <div class="px-8 pb-8 relative">
            <div class="flex flex-col sm:flex-row items-center sm:items-end gap-5 -mt-16 mb-6">
                <div class="w-28 h-28 rounded-full border-4 border-white bg-blue-500 text-white text-4xl font-bold flex items-center justify-center shadow-md relative z-10">
                    {{ substr($siswa->nama, 0, 1) }}
                </div>
                <div class="text-center sm:text-left">
                    <h3 class="text-xl font-bold text-slate-800">{{ $siswa->nama }}</h3>
                    <p class="text-sm text-slate-400">NISN: {{ $siswa->nisn }} | Role: Siswa</p>
                </div>
            </div>

            <!-- Detail Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100 text-sm">
                <!-- Kontak info -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Informasi Kontak Anda</h4>
                    
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center text-sm">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold block uppercase leading-none mb-0.5">Email Akun</span>
                            <span class="font-semibold text-slate-800">{{ $siswa->user->email }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold block uppercase leading-none mb-0.5">Nomor HP / WA</span>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siswa->no_hp) }}" target="_blank" class="font-semibold text-emerald-600 hover:text-emerald-800 flex items-center gap-1">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span>{{ $siswa->no_hp }}</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Penempatan info -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Status Penempatan PKL</h4>
                    
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold block uppercase leading-none mb-0.5">Kelas PKL</span>
                            <span class="font-semibold text-slate-800">{{ $siswa->kelasPkl->nama_kelas ?? 'Belum Ditentukan' }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold block uppercase leading-none mb-0.5">Periode PKL</span>
                            <span class="font-semibold text-slate-800">{{ $siswa->periodePkl->nama_periode ?? 'Belum Ditentukan' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
