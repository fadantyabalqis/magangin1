<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanIndustri extends Model
{
    protected $table = 'laporan_industri';
    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function industri()
    {
        return $this->belongsTo(Industri::class);
    }
}
