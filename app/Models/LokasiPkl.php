<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiPkl extends Model
{
    protected $table = 'lokasi_pkl';
    protected $guarded = [];

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'lokasi_pkl_id');
    }
}
