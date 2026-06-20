<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WargaBelajar extends Model
{
    protected $fillable = [
        'user_id',
        'nik_nisn',
        'nama',
        'alamat',
        'program_studi',
        'foto_profil',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function presensis()
    {
        return $this->hasMany(Presensi::class);
    }
}
