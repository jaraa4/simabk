<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalBelajar extends Model
{
    protected $fillable = [
        'school_id',
        'nama_program',
        'hari',
        'program_studi',
        'instruktur',
        'jam_mulai',
        'jam_selesai',
    ];

    public function presensis()
    {
        return $this->hasMany(Presensi::class, 'jadwal_id');
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'jadwal_belajar_id');
    }

    public function materis()
    {
        return $this->hasMany(MateriBelajar::class, 'jadwal_belajar_id');
    }
}
