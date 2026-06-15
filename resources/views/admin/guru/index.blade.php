@extends('layouts.app')

@section('title', 'Kelola Guru Pembimbing')
@section('page-title', 'Manajemen Guru Pembimbing PKL')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in">
    <!-- List Guru -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-users-line text-primary"></i>
                <span>Daftar Guru Pembimbing</span>
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                        <th class="p-4 pl-6">NIP / Nama</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">No. HP</th>
                        <th class="p-4 pr-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                    @forelse($gurus as $g)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 pl-6">
                                <div class="font-semibold text-slate-800">{{ $g->nama }}</div>
                                <div class="text-[10px] text-slate-400">NIP: {{ $g->nip ?? '-' }}</div>
                            </td>
                            <td class="p-4 text-slate-600">{{ $g->user->email }}</td>
                            <td class="p-4">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $g->no_hp) }}" target="_blank" class="inline-flex items-center gap-1.5 text-emerald-600 hover:text-emerald-800 font-medium">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    <span>{{ $g->no_hp }}</span>
                                </a>
                            </td>
                            <td class="p-4 pr-6 text-right space-x-2">
                                <button onclick="openEditModal({{ $g->id }}, '{{ $g->nama }}', '{{ $g->user->email }}', '{{ $g->nip }}', '{{ $g->no_hp }}')" class="p-2 bg-amber-50 hover:bg-amber-100 text-warning rounded-xl transition-all text-xs focus:outline-none" title="Ubah">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.guru.destroy', $g->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus guru ini? Ini juga akan menghapus akun login mereka.')">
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
                            <td colspan="4" class="p-6 text-center text-slate-400">Belum ada data guru pembimbing.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tambah Guru -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-user-plus text-primary"></i>
            <span>Tambah Guru Baru</span>
        </h3>
        
        <form action="{{ route('admin.guru.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="nama" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap & Gelar</label>
                <input type="text" name="nama" id="nama" required placeholder="Contoh: Budi Utomo, S.Pd."
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="nip" class="block text-sm font-semibold text-slate-700 mb-2">NIP (Optional)</label>
                <input type="text" name="nip" id="nip" placeholder="Contoh: 19880102..."
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="no_hp" class="block text-sm font-semibold text-slate-700 mb-2">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" id="no_hp" required placeholder="Contoh: 0812345678"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Akun</label>
                <input type="email" name="email" id="email" required placeholder="Contoh: guru@sekolah.sch.id"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Kata Sandi Akun</label>
                <input type="password" name="password" id="password" required placeholder="Minimal 6 karakter"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            
            <button type="submit" class="w-full py-3 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-save"></i>
                <span>Simpan Guru</span>
            </button>
        </form>
    </div>
</div>

<!-- Edit Modal Backdrop -->
<div id="edit-modal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 w-full max-w-md overflow-hidden transform transition-all">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-900 text-white">
            <h3 class="text-base font-bold">Ubah Data Guru</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-white focus:outline-none">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        
        <form id="edit-form" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap & Gelar</label>
                <input type="text" name="nama" id="edit_nama" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_nip" class="block text-sm font-semibold text-slate-700 mb-2">NIP (Optional)</label>
                <input type="text" name="nip" id="edit_nip"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_no_hp" class="block text-sm font-semibold text-slate-700 mb-2">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" id="edit_no_hp" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_email" class="block text-sm font-semibold text-slate-700 mb-2">Email Akun</label>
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
    function openEditModal(id, nama, email, nip, no_hp) {
        const modal = document.getElementById('edit-modal');
        const form = document.getElementById('edit-form');
        
        form.action = `/admin/guru/${id}`;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_nip').value = nip === 'null' ? '' : nip;
        document.getElementById('edit_no_hp').value = no_hp;
        document.getElementById('edit_password').value = '';
        
        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }
</script>
@endsection
