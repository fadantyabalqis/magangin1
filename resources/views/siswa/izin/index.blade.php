@extends('layouts.app')

@section('title', 'Ajukan Izin PKL')
@section('page-title', 'Pengajuan Izin & Sakit Siswa')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in">
    <!-- List Izin -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
            <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-primary"></i>
                <span>Riwayat Pengajuan Izin</span>
            </h3>

            <div class="space-y-4">
                @forelse($izins as $i)
                    <div class="p-5 bg-slate-50 border border-slate-100 rounded-2xl flex flex-col sm:flex-row justify-between items-start gap-4 hover:shadow-sm transition-all">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg {{ $i->jenis_izin === 'sakit' ? 'bg-rose-50 text-danger border border-rose-100' : 'bg-blue-50 text-blue-600 border border-blue-100' }}">
                                    {{ uppercase($i->jenis_izin) }}
                                </span>
                                <span class="text-xs text-slate-500 font-medium">
                                    {{ $i->tanggal_mulai->translatedFormat('d M Y') }} s/d {{ $i->tanggal_selesai->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Alasan Pengajuan</span>
                                <p class="text-sm text-slate-700 font-semibold leading-relaxed mt-0.5">{{ $i->alasan ?? 'Tidak ada alasan khusus.' }}</p>
                            </div>
                            
                            @if($i->surat_dokter)
                                <div class="pt-1">
                                    <a href="/{{ $i->surat_dokter }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-blue-600 hover:text-blue-800 font-semibold bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-sm">
                                        <i class="fa-solid fa-file-medical"></i>
                                        <span>Lihat Surat Dokter</span>
                                    </a>
                                </div>
                            @endif

                            @if($i->catatan_industri)
                                <div class="p-3 bg-slate-100/50 border border-slate-200/50 rounded-xl mt-2 text-xs">
                                    <span class="font-bold text-slate-500 block uppercase text-[9px] tracking-wider">Catatan Industri</span>
                                    <p class="text-slate-700 italic mt-0.5">"{{ $i->catatan_industri }}"</p>
                                </div>
                            @endif
                        </div>

                        <!-- Status Badge -->
                        <div class="sm:text-right flex-shrink-0">
                            @if($i->status === 'menunggu')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-warning border border-amber-100">
                                    <span class="w-1.5 h-1.5 bg-warning rounded-full"></span>
                                    <span>Menunggu</span>
                                </span>
                            @elseif($i->status === 'disetujui')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-success border border-emerald-100">
                                    <span class="w-1.5 h-1.5 bg-success rounded-full"></span>
                                    <span>Disetujui</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-danger border border-rose-100">
                                    <span class="w-1.5 h-1.5 bg-danger rounded-full"></span>
                                    <span>Ditolak</span>
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400">Belum ada pengajuan izin/sakit.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Form Izin -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-circle-plus text-primary"></i>
            <span>Form Pengajuan Izin</span>
        </h3>
        
        <form action="{{ route('siswa.izin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label for="jenis_izin" class="block text-sm font-semibold text-slate-700 mb-2">Jenis Pengajuan</label>
                <select name="jenis_izin" id="jenis_izin" required onchange="toggleIzinType()"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <option value="izin">Izin (Keperluan Khusus)</option>
                    <option value="sakit">Sakit</option>
                </select>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_mulai" class="block text-sm font-semibold text-slate-700 mb-2">Mulai Tanggal</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" required value="{{ date('Y-m-d') }}"
                        class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                </div>
                <div>
                    <label for="tanggal_selesai" class="block text-sm font-semibold text-slate-700 mb-2">Selesai Tanggal</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" required value="{{ date('Y-m-d') }}"
                        class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                </div>
            </div>

            <!-- Alasan (Required for Izin, optional or text for sakit) -->
            <div id="alasan-container">
                <label for="alasan" class="block text-sm font-semibold text-slate-700 mb-2">Alasan Pengajuan</label>
                <textarea name="alasan" id="alasan" rows="3" required placeholder="Deskripsikan alasan pengajuan izin Anda..."
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm"></textarea>
            </div>

            <!-- Surat Dokter (Sakit only) -->
            <div id="surat-container" class="hidden">
                <label for="surat_dokter" class="block text-sm font-semibold text-slate-700 mb-2">Unggah Surat Keterangan Dokter (Opsional)</label>
                <input type="file" name="surat_dokter" id="surat_dokter" accept="image/*,application/pdf"
                    class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                <p class="text-[10px] text-slate-400 mt-1">Hanya file gambar/PDF (Max: 2MB)</p>
            </div>
            
            <button type="submit" class="w-full py-3.5 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Kirim Pengajuan</span>
            </button>
        </form>
    </div>
</div>

<script>
    function toggleIzinType() {
        const type = document.getElementById('jenis_izin').value;
        const suratContainer = document.getElementById('surat-container');
        const alasanInput = document.getElementById('alasan');

        if (type === 'sakit') {
            suratContainer.classList.remove('hidden');
            alasanInput.removeAttribute('required');
            alasanInput.placeholder = "Tulis info penyakit (misal: Demam/Flu) - Opsional";
        } else {
            suratContainer.classList.add('hidden');
            alasanInput.setAttribute('required', 'required');
            alasanInput.placeholder = "Deskripsikan alasan pengajuan izin Anda...";
        }
    }
</script>
@endsection
