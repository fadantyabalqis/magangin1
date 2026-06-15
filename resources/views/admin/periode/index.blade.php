@extends('layouts.app')

@section('title', 'Kelola Periode PKL')
@section('page-title', 'Pengaturan Periode Praktik Kerja Lapangan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in">
    <!-- List Periode -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-list-ul text-primary"></i>
                <span>Daftar Periode PKL</span>
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                        <th class="p-4 pl-6">Nama Periode</th>
                        <th class="p-4">Tanggal Mulai</th>
                        <th class="p-4">Tanggal Selesai</th>
                        <th class="p-4 pr-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                    @forelse($periodes as $p)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 pl-6 font-semibold text-slate-800">{{ $p->nama_periode }}</td>
                            <td class="p-4 text-slate-600">{{ $p->tanggal_mulai->translatedFormat('d M Y') }}</td>
                            <td class="p-4 text-slate-600">{{ $p->tanggal_selesai->translatedFormat('d M Y') }}</td>
                            <td class="p-4 pr-6 text-right space-x-2">
                                <button onclick="openEditModal({{ $p->id }}, '{{ $p->nama_periode }}', '{{ $p->tanggal_mulai->toDateString() }}', '{{ $p->tanggal_selesai->toDateString() }}')" class="p-2 bg-amber-50 hover:bg-amber-100 text-warning rounded-xl transition-all text-xs focus:outline-none" title="Ubah">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.periode.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus periode ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-rose-50 hover:bg-rose-100 text-danger rounded-xl transition-all text-xs focus:outline-none" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-slate-400">Belum ada data periode PKL.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tambah Periode -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-circle-plus text-primary"></i>
            <span>Tambah Periode Baru</span>
        </h3>
        
        <form action="{{ route('admin.periode.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="nama_periode" class="block text-sm font-semibold text-slate-700 mb-2">Nama Periode</label>
                <input type="text" name="nama_periode" id="nama_periode" required placeholder="Contoh: Ganjil 2026/2027"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="tanggal_mulai" class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="tanggal_selesai" class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            
            <button type="submit" class="w-full py-3 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-save"></i>
                <span>Simpan Periode</span>
            </button>
        </form>
    </div>
</div>

<!-- Edit Modal Backdrop -->
<div id="edit-modal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 w-full max-w-md overflow-hidden transform transition-all">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-900 text-white">
            <h3 class="text-base font-bold">Ubah Periode</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-white focus:outline-none">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        
        <form id="edit-form" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama_periode" class="block text-sm font-semibold text-slate-700 mb-2">Nama Periode</label>
                <input type="text" name="nama_periode" id="edit_nama_periode" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_tanggal_mulai" class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="edit_tanggal_mulai" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_tanggal_selesai" class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="edit_tanggal_selesai" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            
            <button type="submit" class="w-full py-3 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan</span>
            </button>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, nama, mulai, selesai) {
        const modal = document.getElementById('edit-modal');
        const form = document.getElementById('edit-form');
        
        form.action = `/admin/periode/${id}`;
        document.getElementById('edit_nama_periode').value = nama;
        document.getElementById('edit_tanggal_mulai').value = mulai;
        document.getElementById('edit_tanggal_selesai').value = selesai;
        
        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }
</script>
@endsection
