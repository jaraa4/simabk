<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $fillable = [
        'warga_belajar_id',
        'jadwal_id',
        'tanggal',
        'status',
        'bukti_foto',
    ];

    public function wargaBelajar()
    {
        return $this->belongsTo(WargaBelajar::class);
    }

    public function jadwalBelajar()
    {
        return $this->belongsTo(JadwalBelajar::class, 'jadwal_id');
    }
}
