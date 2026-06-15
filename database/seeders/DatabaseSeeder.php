<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Guru;
use App\Models\Industri;
use App\Models\KelasPkl;
use App\Models\PeriodePkl;
use App\Models\LokasiPkl;
use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\Jurnal;
use App\Models\Izin;
use App\Models\LaporanIndustri;
use App\Models\Penilaian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        User::create([
            'name' => 'Administrator Magangin',
            'email' => 'admin@magangin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Guru
        $userGuru1 = User::create([
            'name' => 'Budi Utomo, S.Pd.',
            'email' => 'guru1@magangin.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);
        $guru1 = Guru::create([
            'user_id' => $userGuru1->id,
            'nip' => '198801022015031002',
            'nama' => 'Budi Utomo, S.Pd.',
            'no_hp' => '081234567001',
        ]);

        $userGuru2 = User::create([
            'name' => 'Siti Aminah, M.T.',
            'email' => 'guru2@magangin.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);
        $guru2 = Guru::create([
            'user_id' => $userGuru2->id,
            'nip' => '199203152019082001',
            'nama' => 'Siti Aminah, M.T.',
            'no_hp' => '081234567002',
        ]);

        // 3. Industri
        $userInd1 = User::create([
            'name' => 'Andi Wijaya (PT Solusi Teknologi)',
            'email' => 'industri1@magangin.com',
            'password' => Hash::make('password'),
            'role' => 'industri',
        ]);
        $industri1 = Industri::create([
            'user_id' => $userInd1->id,
            'nama_perusahaan' => 'PT Solusi Teknologi',
            'nama_pembimbing' => 'Andi Wijaya',
            'no_hp_pembimbing' => '082123456001',
            'alamat' => 'Sudirman Central Business District (SCBD), Jakarta Selatan',
        ]);

        $userInd2 = User::create([
            'name' => 'Bella Citra (PT Creative Media)',
            'email' => 'industri2@magangin.com',
            'password' => Hash::make('password'),
            'role' => 'industri',
        ]);
        $industri2 = Industri::create([
            'user_id' => $userInd2->id,
            'nama_perusahaan' => 'PT Creative Media',
            'nama_pembimbing' => 'Bella Citra',
            'no_hp_pembimbing' => '082123456002',
            'alamat' => 'Jl. Dago No. 120, Coblong, Bandung',
        ]);

        $userInd3 = User::create([
            'name' => 'Candra Putra (CV Cyber Security)',
            'email' => 'industri3@magangin.com',
            'password' => Hash::make('password'),
            'role' => 'industri',
        ]);
        $industri3 = Industri::create([
            'user_id' => $userInd3->id,
            'nama_perusahaan' => 'CV Cyber Security',
            'nama_pembimbing' => 'Candra Putra',
            'no_hp_pembimbing' => '082123456003',
            'alamat' => 'Jl. Manyar Kertoarjo No. 45, Surabaya',
        ]);

        // 4. Kelas PKL
        $kelas1 = KelasPkl::create(['nama_kelas' => 'XI RPL 1']);
        $kelas2 = KelasPkl::create(['nama_kelas' => 'XI RPL 2']);
        $kelas3 = KelasPkl::create(['nama_kelas' => 'XI TKJ 1']);
        $kelas4 = KelasPkl::create(['nama_kelas' => 'XI TKJ 2']);

        // 5. Periode PKL
        $periode = PeriodePkl::create([
            'nama_periode' => 'Semester Ganjil 2026/2027',
            'tanggal_mulai' => Carbon::now()->subDays(30),
            'tanggal_selesai' => Carbon::now()->addDays(150),
        ]);

        // 6. Lokasi PKL
        // Seed locations close to common defaults, with coordinates and radii
        $lokasi1 = LokasiPkl::create([
            'nama_lokasi' => 'Sudirman Plaza (PT Solusi Teknologi)',
            'latitude' => -6.20876,
            'longitude' => 106.84556,
            'radius_meter' => 100,
        ]);
        $lokasi2 = LokasiPkl::create([
            'nama_lokasi' => 'Gedung Dago 120 (PT Creative Media)',
            'latitude' => -6.91746,
            'longitude' => 107.61912,
            'radius_meter' => 150,
        ]);
        $lokasi3 = LokasiPkl::create([
            'nama_lokasi' => 'Cyber Office Manyar (CV Cyber Security)',
            'latitude' => -7.25747,
            'longitude' => 112.75209,
            'radius_meter' => 80,
        ]);

        // 7. Siswa
        // Siswa 1 (RPL 1, Guru 1, PT Solusi Teknologi, Lokasi 1, 08:00 - 16:00)
        $userSiswa1 = User::create([
            'name' => 'Adi Pratama',
            'email' => 'siswa1@magangin.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
        $siswa1 = Siswa::create([
            'user_id' => $userSiswa1->id,
            'nisn' => '26101901',
            'nama' => 'Adi Pratama',
            'no_hp' => '087812345001',
            'kelas_pkl_id' => $kelas1->id,
            'guru_id' => $guru1->id,
            'industri_id' => $industri1->id,
            'lokasi_pkl_id' => $lokasi1->id,
            'periode_pkl_id' => $periode->id,
            'jam_masuk' => '08:00',
            'jam_pulang' => '16:00',
        ]);

        // Siswa 2 (RPL 2, Guru 1, PT Creative Media, Lokasi 2, 07:30 - 15:30)
        $userSiswa2 = User::create([
            'name' => 'Bunga Lestari',
            'email' => 'siswa2@magangin.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
        $siswa2 = Siswa::create([
            'user_id' => $userSiswa2->id,
            'nisn' => '26101902',
            'nama' => 'Bunga Lestari',
            'no_hp' => '087812345002',
            'kelas_pkl_id' => $kelas2->id,
            'guru_id' => $guru1->id,
            'industri_id' => $industri2->id,
            'lokasi_pkl_id' => $lokasi2->id,
            'periode_pkl_id' => $periode->id,
            'jam_masuk' => '07:30',
            'jam_pulang' => '15:30',
        ]);

        // Siswa 3 (TKJ 1, Guru 2, CV Cyber Security, Lokasi 3, 07:00 - 15:00)
        $userSiswa3 = User::create([
            'name' => 'Citra Dewi',
            'email' => 'siswa3@magangin.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
        $siswa3 = Siswa::create([
            'user_id' => $userSiswa3->id,
            'nisn' => '26101903',
            'nama' => 'Citra Dewi',
            'no_hp' => '087812345003',
            'kelas_pkl_id' => $kelas3->id,
            'guru_id' => $guru2->id,
            'industri_id' => $industri3->id,
            'lokasi_pkl_id' => $lokasi3->id,
            'periode_pkl_id' => $periode->id,
            'jam_masuk' => '07:00',
            'jam_pulang' => '15:00',
        ]);

        // Siswa 4 (TKJ 2, Guru 2, Unassigned)
        $userSiswa4 = User::create([
            'name' => 'Dodi Setiawan',
            'email' => 'siswa4@magangin.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
        $siswa4 = Siswa::create([
            'user_id' => $userSiswa4->id,
            'nisn' => '26101904',
            'nama' => 'Dodi Setiawan',
            'no_hp' => '087812345004',
            'kelas_pkl_id' => $kelas4->id,
            'guru_id' => $guru2->id,
            'industri_id' => null,
            'lokasi_pkl_id' => null,
            'periode_pkl_id' => $periode->id,
            'jam_masuk' => '07:00',
            'jam_pulang' => '15:00',
        ]);

        // 8. Seed Absensi History
        // Seed past 3 days of attendance (e.g. June 8, 9, 10)
        $dates = [
            Carbon::now()->subDays(3)->toDateString(),
            Carbon::now()->subDays(2)->toDateString(),
            Carbon::now()->subDays(1)->toDateString(),
        ];

        foreach ($dates as $date) {
            // Student 1 (Present, Present, Present)
            Absensi::create([
                'siswa_id' => $siswa1->id,
                'tanggal' => $date,
                'jam_masuk' => '07:55:00',
                'jam_pulang' => '16:05:00',
                'lat_masuk' => -6.20876,
                'lng_masuk' => 106.84556,
                'lat_pulang' => -6.20876,
                'lng_pulang' => 106.84556,
                'status_masuk' => 'hadir',
                'status_pulang' => 'hadir',
            ]);

            // Student 2 (Present, Late, Present)
            Absensi::create([
                'siswa_id' => $siswa2->id,
                'tanggal' => $date,
                'jam_masuk' => $date === $dates[1] ? '08:15:00' : '07:25:00', // late on day 2
                'jam_pulang' => '15:35:00',
                'lat_masuk' => -6.91746,
                'lng_masuk' => 107.61912,
                'lat_pulang' => -6.91746,
                'lng_pulang' => 107.61912,
                'status_masuk' => $date === $dates[1] ? 'terlambat' : 'hadir',
                'status_pulang' => 'hadir',
            ]);

            // Student 3 (Present, Sick/Permit on day 2, Present)
            if ($date === $dates[1]) {
                Absensi::create([
                    'siswa_id' => $siswa3->id,
                    'tanggal' => $date,
                    'status_masuk' => 'izin',
                ]);
            } else {
                Absensi::create([
                    'siswa_id' => $siswa3->id,
                    'tanggal' => $date,
                    'jam_masuk' => '06:50:00',
                    'jam_pulang' => '15:10:00',
                    'lat_masuk' => -7.25747,
                    'lng_masuk' => 112.75209,
                    'lat_pulang' => -7.25747,
                    'lng_pulang' => 112.75209,
                    'status_masuk' => 'hadir',
                    'status_pulang' => 'hadir',
                ]);
            }
        }

        // 9. Seed Jurnal History
        foreach ($dates as $date) {
            Jurnal::create([
                'siswa_id' => $siswa1->id,
                'tanggal' => $date,
                'aktivitas' => 'Melakukan setup project database dan membuat module API Authentication',
                'kendala' => 'Sempat mengalami error CORS di frontend',
                'catatan' => 'Sangat bagus, teruskan pekerjaan API-nya.',
            ]);

            Jurnal::create([
                'siswa_id' => $siswa2->id,
                'tanggal' => $date,
                'aktivitas' => 'Membuat asset desain konten media sosial Instagram dan Tiktok perusahaan',
                'kendala' => 'Komputer sempat melambat saat merender video',
                'catatan' => 'Desain rapi, pastikan watermark ukuran sesuai.',
            ]);

            if ($date !== $dates[1]) {
                Jurnal::create([
                    'siswa_id' => $siswa3->id,
                    'tanggal' => $date,
                    'aktivitas' => 'Melakukan monitoring server Linux CentOS dan konfigurasi firewall iptables',
                    'kendala' => 'Ada beberapa port yang diblokir oleh provider ISP',
                    'catatan' => 'Kerja bagus, selalu catat port yang diubah.',
                ]);
            }
        }

        // 10. Seed Izin
        Izin::create([
            'siswa_id' => $siswa3->id,
            'jenis_izin' => 'izin',
            'tanggal_mulai' => $dates[1],
            'tanggal_selesai' => $dates[1],
            'alasan' => 'Ada keperluan keluarga, menghadiri pernikahan kakak di luar kota.',
            'status' => 'disetujui',
            'catatan_industri' => 'Disetujui. Silakan jaga kesehatan di jalan.',
        ]);

        Izin::create([
            'siswa_id' => $siswa1->id,
            'jenis_izin' => 'sakit',
            'tanggal_mulai' => Carbon::now()->addDays(2)->toDateString(),
            'tanggal_selesai' => Carbon::now()->addDays(3)->toDateString(),
            'alasan' => 'Demam tinggi dan disarankan istirahat oleh dokter',
            'surat_dokter' => 'dummy_surat_dokter.jpg',
            'status' => 'menunggu',
        ]);

        // 11. Seed Laporan Pelanggaran
        LaporanIndustri::create([
            'industri_id' => $industri2->id,
            'siswa_id' => $siswa2->id,
            'tanggal' => $dates[1],
            'jenis_pelanggaran' => 'Disiplin Waktu',
            'deskripsi' => 'Siswa datang terlambat lebih dari 45 menit tanpa konfirmasi terlebih dahulu.',
            'status_tindak_lanjut' => 'proses',
        ]);

        // 12. Seed Penilaian
        Penilaian::create([
            'siswa_id' => $siswa1->id,
            'nilai_disiplin_industri' => 88,
            'nilai_kerjasama_industri' => 90,
            'nilai_tanggung_jawab_industri' => 85,
            'nilai_komunikasi_industri' => 87,
            'nilai_keterampilan_industri' => 92,
            'rata_rata_industri' => 88.40,
            'nilai_kedisiplinan_guru' => 90,
            'nilai_keaktifan_guru' => 88,
            'nilai_sikap_guru' => 95,
            'nilai_tanggung_jawab_guru' => 90,
            'rata_rata_guru' => 90.75,
        ]);
    }
}
