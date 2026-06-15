@extends('layouts.app')

@section('title', 'Kelola Siswa')
@section('page-title', 'Manajemen Siswa Praktik Kerja Lapangan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in">
    <!-- List Siswa -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-user-graduate text-primary"></i>
                <span>Daftar Siswa Terdaftar</span>
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                        <th class="p-4 pl-6">Nama / NISN</th>
                        <th class="p-4">Akun & Kontak</th>
                        <th class="p-4">Penempatan PKL</th>
                        <th class="p-4 pr-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                    @forelse($siswas as $s)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 pl-6">
                                <div class="font-bold text-slate-800">{{ $s->nama }}</div>
                                <div class="text-[10px] text-slate-400">NISN: {{ $s->nisn }} | Kelas: {{ $s->kelasPkl->nama_kelas ?? 'Belum Diatur' }}</div>
                            </td>
                            <td class="p-4">
                                <div class="text-xs text-slate-600">{{ $s->user->email }}</div>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $s->no_hp) }}" target="_blank" class="inline-flex items-center gap-1.5 text-emerald-600 hover:text-emerald-800 font-medium text-xs mt-0.5">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    <span>{{ $s->no_hp }}</span>
                                </a>
                            </td>
                            <td class="p-4">
                                <div class="text-xs text-slate-800 font-semibold">{{ $s->industri->nama_perusahaan ?? 'Belum Diplot' }}</div>
                                <div class="text-[10px] text-slate-400">Pembimbing: {{ $s->guru->nama ?? 'Belum Diplot' }}</div>
                            </td>
                            <td class="p-4 pr-6 text-right space-x-2">
                                <button onclick="openEditModal({{ $s->id }}, '{{ $s->nama }}', '{{ $s->user->email }}', '{{ $s->nisn }}', '{{ $s->no_hp }}')" class="p-2 bg-amber-50 hover:bg-amber-100 text-warning rounded-xl transition-all text-xs focus:outline-none" title="Ubah">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.siswa.destroy', $s->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus siswa ini? Ini juga akan menghapus akun login mereka.')">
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
                            <td colspan="4" class="p-6 text-center text-slate-400">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tambah Siswa -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-circle-plus text-primary"></i>
            <span>Tambah Siswa Baru</span>
        </h3>
        
        <form action="{{ route('admin.siswa.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="nama" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap Siswa</label>
                <input type="text" name="nama" id="nama" required placeholder="Contoh: Adi Pratama"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="nisn" class="block text-sm font-semibold text-slate-700 mb-2">NISN</label>
                <input type="text" name="nisn" id="nisn" required placeholder="Contoh: 0054321..."
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="no_hp" class="block text-sm font-semibold text-slate-700 mb-2">Nomor HP / WhatsApp Siswa</label>
                <input type="text" name="no_hp" id="no_hp" required placeholder="Contoh: 0812345678"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Akun (Login)</label>
                <input type="email" name="email" id="email" required placeholder="Contoh: siswa@sekolah.sch.id"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Kata Sandi Akun</label>
                <input type="password" name="password" id="password" required placeholder="Minimal 6 karakter"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            
            <button type="submit" class="w-full py-3 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-save"></i>
                <span>Simpan Siswa</span>
            </button>
        </form>
    </div>
</div>

<!-- Edit Modal Backdrop -->
<div id="edit-modal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 w-full max-w-md overflow-hidden transform transition-all">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-900 text-white">
            <h3 class="text-base font-bold">Ubah Data Siswa</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-white focus:outline-none">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        
        <form id="edit-form" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="nama" id="edit_nama" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_nisn" class="block text-sm font-semibold text-slate-700 mb-2">NISN</label>
                <input type="text" name="nisn" id="edit_nisn" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div>
                <label for="edit_no_hp" class="block text-sm font-semibold text-slate-700 mb-2">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" id="edit_no_hp" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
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
    function openEditModal(id, nama, email, nisn, no_hp) {
        const modal = document.getElementById('edit-modal');
        const form = document.getElementById('edit-form');
        
        form.action = `/admin/siswa/${id}`;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_nisn').value = nisn;
        document.getElementById('edit_no_hp').value = no_hp;
        document.getElementById('edit_password').value = '';
        
        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }
</script>
@endsection
