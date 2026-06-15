@extends('layouts.app')

@section('title', 'Kelola Lokasi Absensi')
@section('page-title', 'Pengaturan Geo-Location Check-In')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in">
    <!-- List Lokasi -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-map-location-dot text-primary"></i>
                <span>Daftar Lokasi Absensi</span>
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-500 font-semibold uppercase">
                        <th class="p-4 pl-6">Nama Lokasi</th>
                        <th class="p-4">Latitude</th>
                        <th class="p-4">Longitude</th>
                        <th class="p-4">Radius</th>
                        <th class="p-4 pr-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-600 divide-y divide-slate-100">
                    @forelse($lokasis as $l)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="p-4 pl-6">
                                <div class="font-semibold text-slate-800">{{ $l->nama_lokasi }}</div>
                            </td>
                            <td class="p-4 font-mono text-xs">{{ $l->latitude }}</td>
                            <td class="p-4 font-mono text-xs">{{ $l->longitude }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-600">
                                    {{ $l->radius_meter }} Meter
                                </span>
                            </td>
                            <td class="p-4 pr-6 text-right space-x-2">
                                <button onclick="openEditModal({{ $l->id }}, '{{ $l->nama_lokasi }}', {{ $l->latitude }}, {{ $l->longitude }}, {{ $l->radius_meter }})" class="p-2 bg-amber-50 hover:bg-amber-100 text-warning rounded-xl transition-all text-xs focus:outline-none" title="Ubah">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.lokasi.destroy', $l->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lokasi ini?')">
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
                            <td colspan="5" class="p-6 text-center text-slate-400">Belum ada data lokasi absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tambah Lokasi -->
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-circle-plus text-primary"></i>
            <span>Tambah Lokasi Baru</span>
        </h3>
        
        <form action="{{ route('admin.lokasi.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="nama_lokasi" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lokasi</label>
                <input type="text" name="nama_lokasi" id="nama_lokasi" required placeholder="Contoh: Kantor Sudirman Suite"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="latitude" class="block text-sm font-semibold text-slate-700 mb-2">Latitude</label>
                    <input type="number" name="latitude" id="latitude" step="any" required placeholder="-6.2088"
                        class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
                </div>
                <div>
                    <label for="longitude" class="block text-sm font-semibold text-slate-700 mb-2">Longitude</label>
                    <input type="number" name="longitude" id="longitude" step="any" required placeholder="106.8456"
                        class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
                </div>
            </div>
            <div>
                <label for="radius_meter" class="block text-sm font-semibold text-slate-700 mb-2">Radius Absensi (Meter)</label>
                <input type="number" name="radius_meter" id="radius_meter" required placeholder="Contoh: 100" min="5"
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            
            <button type="submit" class="w-full py-3 bg-primary hover:bg-blue-600 active:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-save"></i>
                <span>Simpan Lokasi</span>
            </button>
        </form>
    </div>
</div>

<!-- Edit Modal Backdrop -->
<div id="edit-modal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 w-full max-w-md overflow-hidden transform transition-all">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-900 text-white">
            <h3 class="text-base font-bold">Ubah Lokasi</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-white focus:outline-none">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        
        <form id="edit-form" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama_lokasi" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lokasi</label>
                <input type="text" name="nama_lokasi" id="edit_nama_lokasi" required
                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="edit_latitude" class="block text-sm font-semibold text-slate-700 mb-2">Latitude</label>
                    <input type="number" name="latitude" id="edit_latitude" step="any" required
                        class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
                </div>
                <div>
                    <label for="edit_longitude" class="block text-sm font-semibold text-slate-700 mb-2">Longitude</label>
                    <input type="number" name="longitude" id="edit_longitude" step="any" required
                        class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
                </div>
            </div>
            <div>
                <label for="edit_radius_meter" class="block text-sm font-semibold text-slate-700 mb-2">Radius Absensi (Meter)</label>
                <input type="number" name="radius_meter" id="edit_radius_meter" required min="5"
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
    function openEditModal(id, nama, lat, lng, radius) {
        const modal = document.getElementById('edit-modal');
        const form = document.getElementById('edit-form');
        
        form.action = `/admin/lokasi/${id}`;
        document.getElementById('edit_nama_lokasi').value = nama;
        document.getElementById('edit_latitude').value = lat;
        document.getElementById('edit_longitude').value = lng;
        document.getElementById('edit_radius_meter').value = radius;
        
        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }
</script>
@endsection
