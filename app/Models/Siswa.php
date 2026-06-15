<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelasPkl()
    {
        return $this->belongsTo(KelasPkl::class, 'kelas_pkl_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function industri()
    {
        return $this->belongsTo(Industri::class, 'industri_id');
    }

    public function lokasiPkl()
    {
        return $this->belongsTo(LokasiPkl::class, 'lokasi_pkl_id');
    }

    public function periodePkl()
    {
        return $this->belongsTo(PeriodePkl::class, 'periode_pkl_id');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }

    public function izin()
    {
        return $this->hasMany(Izin::class, 'siswa_id');
    }

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class, 'siswa_id');
    }

    public function laporanIndustri()
    {
        return $this->hasMany(LaporanIndustri::class, 'siswa_id');
    }

    public function penilaian()
    {
        return $this->hasOne(Penilaian::class, 'siswa_id');
    }
}
