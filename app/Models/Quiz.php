<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = ['jadwal_belajar_id', 'judul', 'deskripsi', 'waktu_menit', 'status'];

    public function jadwalBelajar()
    {
        return $this->belongsTo(JadwalBelajar::class);
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }

    public function results()
    {
        return $this->hasMany(QuizResult::class);
    }
}
