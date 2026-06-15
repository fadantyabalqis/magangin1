<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelasPkl extends Model
{
    protected $table = 'kelas_pkl';
    protected $guarded = [];

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_pkl_id');
    }
}
