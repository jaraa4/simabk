<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriBelajar extends Model
{
    protected $fillable = [
        'jadwal_belajar_id',
        'judul_materi',
        'deskripsi',
        'file_path',
    ];

    public function jadwalBelajar()
    {
        return $this->belongsTo(JadwalBelajar::class, 'jadwal_belajar_id');
    }
}
