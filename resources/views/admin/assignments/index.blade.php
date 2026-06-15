@extends('layouts.app')

@section('title', 'Mapping & Penjadwalan PKL')
@section('page-title', 'Mapping & Jadwal Penempatan Siswa')

@section('content')
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col animate-fade-in">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
            <i class="fa-solid fa-link text-primary"></i>
            <span>Mapping & Jam Kerja Siswa</span>
        </h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                    <th class="p-4 pl-6">Siswa & Kelas</th>
                    <th class="p-4">Perusahaan & Lokasi</th>
                    <th class="p-4">Pembimbing & Periode</th>
                    <th class="p-4">Jam Kerja</th>
                    <th class="p-4 pr-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                @forelse($siswas as $s)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-4 pl-6">
                            <div class="font-bold text-slate-800">{{ $s->nama }}</div>
                            <div class="text-xs text-slate-400">NISN: {{ $s->nisn }}</div>
                            <div class="mt-1">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 uppercase">
                                    {{ $s->kelasPkl->nama_kelas ?? 'Kelas: Unassigned' }}
                                </span>
                            </div>
                        </td>
                        <td class="p-4">
                            @if($s->industri)
                                <div class="font-semibold text-slate-800">{{ $s->industri->nama_perusahaan }}</div>
                                <div class="text-xs text-slate-400 flex items-center gap-1">
                                    <i class="fa-solid fa-location-dot text-primary"></i>
                                    <span>{{ $s->lokasiPkl->nama_lokasi ?? 'Lokasi GPS: Unset' }}</span>
                                </div>
                            @else
                                <span class="text-xs text-slate-400 italic">Belum Ditempatkan</span>
                            @endif
                        </td>
                        <td class="p-4">
                            @if($s->guru)
                                <div class="font-semibold text-slate-800">{{ $s->guru->nama }}</div>
                                <div class="text-xs text-slate-400">Periode: {{ $s->periodePkl->nama_periode ?? 'Unset' }}</div>
                            @else
                                <span class="text-xs text-slate-400 italic">Belum Diplot Pembimbing</span>
                            @endif
                        </td>
                        <td class="p-4">
                            <div class="font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-slate-400"></i>
                                <span>{{ substr($s->jam_masuk, 0, 5) }} - {{ substr($s->jam_pulang, 0, 5) }}</span>
                            </div>
                        </td>
                        <td class="p-4 pr-6 text-right">
                            <button onclick="openAssignModal({{ json_encode($s) }})" class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-primary rounded-xl font-semibold transition-all text-xs focus:outline-none">
                                <i class="fa-solid fa-circle-nodes mr-1.5"></i>
                                <span>Plot Penempatan</span>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-slate-400">Belum ada data siswa. Daftarkan siswa terlebih dahulu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Assign Modal Backdrop -->
<div id="assign-modal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 w-full max-w-lg overflow-hidden transform transition-all">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-900 text-white">
            <div>
                <h3 class="text-base font-bold">Plot Penempatan & Jam Kerja</h3>
                <span id="assign-student-name" class="text-xs text-slate-400 font-medium"></span>
            </div>
            <button onclick="closeAssignModal()" class="text-slate-400 hover:text-white focus:outline-none">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        
        <form id="assign-form" method="POST" class="p-6 space-y-4">
            @csrf
            
            <div class="grid grid-cols-2 gap-4">
                <!-- Kelas -->
                <div>
                    <label for="kelas_pkl_id" class="block text-sm font-semibold text-slate-700 mb-2">Kelas PKL</label>
                    <select name="kelas_pkl_id" id="kelas_pkl_id" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Periode -->
                <div>
                    <label for="periode_pkl_id" class="block text-sm font-semibold text-slate-700 mb-2">Periode PKL</label>
                    <select name="periode_pkl_id" id="periode_pkl_id" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        <option value="">-- Pilih Periode --</option>
                        @foreach($periodes as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_periode }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Industri -->
                <div>
                    <label for="industri_id" class="block text-sm font-semibold text-slate-700 mb-2">Tempat Industri</label>
                    <select name="industri_id" id="industri_id" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        <option value="">-- Pilih Industri --</option>
                        @foreach($industris as $ind)
                            <option value="{{ $ind->id }}">{{ $ind->nama_perusahaan }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Lokasi (GPS) -->
                <div>
                    <label for="lokasi_pkl_id" class="block text-sm font-semibold text-slate-700 mb-2">Lokasi GPS & Radius</label>
                    <select name="lokasi_pkl_id" id="lokasi_pkl_id" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        <option value="">-- Pilih Lokasi GPS --</option>
                        @foreach($lokasis as $l)
                            <option value="{{ $l->id }}">{{ $l->nama_lokasi }} ({{ $l->radius_meter }}m)</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Guru Pembimbing -->
            <div>
                <label for="guru_id" class="block text-sm font-semibold text-slate-700 mb-2">Guru Pembimbing Lapangan</label>
                <select name="guru_id" id="guru_id" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <option value="">-- Pilih Guru --</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}">{{ $g->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Jam Masuk -->
                <div>
                    <label for="jam_masuk" class="block text-sm font-semibold text-slate-700 mb-2">Jam Masuk Absensi</label>
                    <input type="time" name="jam_masuk" id="jam_masuk" required
                        class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                </div>
                <!-- Jam Pulang -->
                <div>
                    <label for="jam_pulang" class="block text-sm font-semibold text-slate-700 mb-2">Jam Pulang Absensi</label>
                    <input type="time" name="jam_pulang" id="jam_pulang" required
                        class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                </div>
            </div>
            
            <button type="submit" class="w-full py-3.5 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2 mt-4">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Penempatan</span>
            </button>
        </form>
    </div>
</div>

<script>
    function openAssignModal(siswa) {
        const modal = document.getElementById('assign-modal');
        const form = document.getElementById('assign-form');
        
        form.action = `/admin/assignments/${siswa.id}`;
        document.getElementById('assign-student-name').innerText = `${siswa.nama} (NISN: ${siswa.nisn})`;
        
        // Pre-fill fields
        document.getElementById('kelas_pkl_id').value = siswa.kelas_pkl_id || '';
        document.getElementById('periode_pkl_id').value = siswa.periode_pkl_id || '';
        document.getElementById('industri_id').value = siswa.industri_id || '';
        document.getElementById('lokasi_pkl_id').value = siswa.lokasi_pkl_id || '';
        document.getElementById('guru_id').value = siswa.guru_id || '';
        
        // Remove seconds from time string (e.g. 08:00:00 -> 08:00)
        document.getElementById('jam_masuk').value = (siswa.jam_masuk || '07:00').substring(0, 5);
        document.getElementById('jam_pulang').value = (siswa.jam_pulang || '15:00').substring(0, 5);
        
        modal.classList.remove('hidden');
    }

    function closeAssignModal() {
        document.getElementById('assign-modal').classList.add('hidden');
    }
</script>
@endsection
