@extends('layouts.app')

@section('title', 'Kelola Kelas PKL')
@section('page-title', 'Pengaturan Kelas Praktik Kerja Lapangan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in">
    <!-- List Kelas -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-list-ul text-primary"></i>
                <span>Daftar Kelas PKL</span>
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                        <th class="p-4 pl-6">ID</th>
                        <th class="p-4">Nama Kelas</th>
                        <th class="p-4">Total Siswa Mapped</th>
                        <th class="p-4 pr-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                    @forelse($kelas as $k)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 pl-6 font-semibold text-slate-800">#{{ $k->id }}</td>
                            <td class="p-4 font-medium text-slate-800">{{ $k->nama_kelas }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">
                                    {{ $k->siswa_count }} Siswa
                                </span>
                            </td>
                            <td class="p-4 pr-6 text-right space-x-2">
                                <button onclick="openEditModal({{ $k->id }}, '{{ $k->nama_kelas }}')" class="p-2 bg-amber-50 hover:bg-amber-100 text-warning rounded-xl transition-all text-xs focus:outline-none" title="Ubah">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.kelas.destroy', $k->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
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
                            <td colspan="4" class="p-6 text-center text-slate-400">Belum ada data kelas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tambah Kelas -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-circle-plus text-primary"></i>
            <span>Tambah Kelas Baru</span>
        </h3>
        
        <form action="{{ route('admin.kelas.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="nama_kelas" class="block text-sm font-semibold text-slate-700 mb-2">Nama Kelas</label>
                <input type="text" name="nama_kelas" id="nama_kelas" required placeholder="Contoh: XI RPL 1"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            
            <button type="submit" class="w-full py-3 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-save"></i>
                <span>Simpan Kelas</span>
            </button>
        </form>
    </div>
</div>

<!-- Edit Modal Backdrop -->
<div id="edit-modal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 w-full max-w-md overflow-hidden transform transition-all">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-900 text-white">
            <h3 class="text-base font-bold">Ubah Kelas</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-white focus:outline-none">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        
        <form id="edit-form" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama_kelas" class="block text-sm font-semibold text-slate-700 mb-2">Nama Kelas</label>
                <input type="text" name="nama_kelas" id="edit_nama_kelas" required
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
    function openEditModal(id, nama) {
        const modal = document.getElementById('edit-modal');
        const form = document.getElementById('edit-form');
        const input = document.getElementById('edit_nama_kelas');
        
        form.action = `/admin/kelas/${id}`;
        input.value = nama;
        
        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }
</script>
@endsection
