@extends('layouts.app')

@section('title', 'Jurnal Harian')
@section('page-title', 'Pencatatan Jurnal Harian PKL')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in">
    <!-- List Jurnal -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
            <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-book-open text-primary"></i>
                <span>Riwayat Jurnal Harian</span>
            </h3>

            <div class="space-y-6">
                @forelse($jurnals as $j)
                    <div class="p-5 bg-slate-50 border border-slate-100 rounded-2xl space-y-3 relative hover:shadow-sm transition-all">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold px-3 py-1 bg-white border border-slate-200 text-slate-600 rounded-lg">
                                <i class="fa-regular fa-calendar mr-1"></i>
                                {{ $j->tanggal->translatedFormat('d F Y') }}
                            </span>
                        </div>
                        
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Aktivitas Hari Ini</span>
                            <p class="text-sm text-slate-800 font-medium leading-relaxed mt-0.5">{{ $j->aktivitas }}</p>
                        </div>
                        
                        @if($j->kendala)
                            <div class="pt-2 border-t border-slate-200/50">
                                <span class="text-[10px] text-rose-500 font-bold uppercase tracking-wider block">Kendala / Masalah</span>
                                <p class="text-xs text-rose-700 font-medium mt-0.5">{{ $j->kendala }}</p>
                            </div>
                        @endif
                        
                        @if($j->catatan)
                            <div class="mt-3 p-3 bg-blue-50/50 border border-blue-100/50 rounded-xl">
                                <span class="text-[10px] text-blue-600 font-bold uppercase tracking-wider block">Catatan Pembimbing</span>
                                <p class="text-xs text-blue-800 italic font-medium mt-0.5">"{{ $j->catatan }}"</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400">Belum ada jurnal yang dicatat. Mulai catat hari ini!</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Tambah Jurnal -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-pen-nib text-primary"></i>
            <span>Tulis Jurnal Hari Ini</span>
        </h3>
        
        <form action="{{ route('siswa.jurnal.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="tanggal" class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Kegiatan</label>
                <input type="date" name="tanggal" id="tanggal" required value="{{ date('Y-m-d') }}"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="aktivitas" class="block text-sm font-semibold text-slate-700 mb-2">Aktivitas Hari Ini</label>
                <textarea name="aktivitas" id="aktivitas" rows="4" required placeholder="Deskripsikan pekerjaan Anda secara rinci..."
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm"></textarea>
            </div>
            <div>
                <label for="kendala" class="block text-sm font-semibold text-slate-700 mb-2">Kendala (Optional)</label>
                <textarea name="kendala" id="kendala" rows="2" placeholder="Masalah yang Anda hadapi..."
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm"></textarea>
            </div>
            
            <button type="submit" class="w-full py-3.5 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-save"></i>
                <span>Simpan Jurnal</span>
            </button>
        </form>
    </div>
</div>
@endsection
