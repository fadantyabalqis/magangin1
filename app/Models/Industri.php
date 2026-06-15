<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Industri extends Model
{
    protected $table = 'industri';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'industri_id');
    }

    public function laporanIndustri()
    {
        return $this->hasMany(LaporanIndustri::class, 'industri_id');
    }
}
