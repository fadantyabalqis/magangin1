@extends('layouts.app')

@section('title', 'Kelola Industri PKL')
@section('page-title', 'Manajemen Mitra Industri & Perusahaan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in">
    <!-- List Industri -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-building-user text-primary"></i>
                <span>Daftar Mitra Industri / Perusahaan</span>
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                        <th class="p-4 pl-6">Perusahaan / Pembimbing</th>
                        <th class="p-4">Email Akun</th>
                        <th class="p-4">No. HP Pembimbing</th>
                        <th class="p-4 pr-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                    @forelse($industris as $ind)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 pl-6">
                                <div class="font-bold text-slate-800">{{ $ind->nama_perusahaan }}</div>
                                <div class="text-xs text-slate-400">Pembimbing: {{ $ind->nama_pembimbing }}</div>
                            </td>
                            <td class="p-4 text-slate-600">{{ $ind->user->email }}</td>
                            <td class="p-4">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $ind->no_hp_pembimbing) }}" target="_blank" class="inline-flex items-center gap-1.5 text-emerald-600 hover:text-emerald-800 font-medium">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    <span>{{ $ind->no_hp_pembimbing }}</span>
                                </a>
                            </td>
                            <td class="p-4 pr-6 text-right space-x-2">
                                <button onclick="openEditModal({{ $ind->id }}, '{{ $ind->nama_perusahaan }}', '{{ $ind->nama_pembimbing }}', '{{ $ind->user->email }}', '{{ $ind->no_hp_pembimbing }}', '{{ addslashes($ind->alamat) }}')" class="p-2 bg-amber-50 hover:bg-amber-100 text-warning rounded-xl transition-all text-xs focus:outline-none" title="Ubah">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.industri.destroy', $ind->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mitra industri ini? Ini juga akan menghapus akun login mereka.')">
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
                            <td colspan="4" class="p-6 text-center text-slate-400">Belum ada data mitra industri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tambah Industri -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-circle-plus text-primary"></i>
            <span>Tambah Mitra Baru</span>
        </h3>
        
        <form action="{{ route('admin.industri.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="nama_perusahaan" class="block text-sm font-semibold text-slate-700 mb-2">Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" id="nama_perusahaan" required placeholder="Contoh: PT Telkom Indonesia"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="nama_pembimbing" class="block text-sm font-semibold text-slate-700 mb-2">Nama Pembimbing Lapangan</label>
                <input type="text" name="nama_pembimbing" id="nama_pembimbing" required placeholder="Contoh: Andi Wijaya"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="no_hp_pembimbing" class="block text-sm font-semibold text-slate-700 mb-2">Nomor HP / WA Pembimbing</label>
                <input type="text" name="no_hp_pembimbing" id="no_hp_pembimbing" required placeholder="Contoh: 0812345678"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="alamat" class="block text-sm font-semibold text-slate-700 mb-2">Alamat Kantor/Perusahaan</label>
                <textarea name="alamat" id="alamat" rows="2" placeholder="Alamat lengkap..."
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm"></textarea>
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Akun (Login)</label>
                <input type="email" name="email" id="email" required placeholder="Contoh: telkom@magangin.com"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Kata Sandi Akun</label>
                <input type="password" name="password" id="password" required placeholder="Minimal 6 karakter"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            
            <button type="submit" class="w-full py-3 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-save"></i>
                <span>Simpan Industri</span>
            </button>
        </form>
    </div>
</div>

<!-- Edit Modal Backdrop -->
<div id="edit-modal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 w-full max-w-md overflow-hidden transform transition-all">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-900 text-white">
            <h3 class="text-base font-bold">Ubah Data Industri</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-white focus:outline-none">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        
        <form id="edit-form" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama_perusahaan" class="block text-sm font-semibold text-slate-700 mb-2">Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" id="edit_nama_perusahaan" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_nama_pembimbing" class="block text-sm font-semibold text-slate-700 mb-2">Nama Pembimbing Lapangan</label>
                <input type="text" name="nama_pembimbing" id="edit_nama_pembimbing" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_no_hp_pembimbing" class="block text-sm font-semibold text-slate-700 mb-2">Nomor HP / WA Pembimbing</label>
                <input type="text" name="no_hp_pembimbing" id="edit_no_hp_pembimbing" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_alamat" class="block text-sm font-semibold text-slate-700 mb-2">Alamat Kantor/Perusahaan</label>
                <textarea name="alamat" id="edit_alamat" rows="2"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm"></textarea>
            </div>
            <div>
                <label for="edit_email" class="block text-sm font-semibold text-slate-700 mb-2">Email Akun (Login)</label>
                <input type="email" name="email" id="edit_email" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_password" class="block text-sm font-semibold text-slate-700 mb-2">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" id="edit_password" placeholder="Minimal 6 karakter"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            
            <button type="submit" class="w-full py-3 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan</span>
            </button>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, perusahaan, pembimbing, email, no_hp, alamat) {
        const modal = document.getElementById('edit-modal');
        const form = document.getElementById('edit-form');
        
        form.action = `/admin/industri/${id}`;
        document.getElementById('edit_nama_perusahaan').value = perusahaan;
        document.getElementById('edit_nama_pembimbing').value = pembimbing;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_no_hp_pembimbing').value = no_hp;
        document.getElementById('edit_alamat').value = alamat;
        document.getElementById('edit_password').value = '';
        
        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }
</script>
@endsection
