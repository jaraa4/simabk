<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $fillable = ['jadwal_belajar_id', 'guru_id', 'judul', 'deskripsi', 'deadline'];

    protected $casts = ['deadline' => 'date'];

    public function jadwalBelajar()
    {
        return $this->belongsTo(JadwalBelajar::class, 'jadwal_belajar_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function submissions()
    {
        return $this->hasMany(TugasSubmission::class, 'tugas_id');
    }

    public function isDeadlinePassed()
    {
        return now()->greaterThan($this->deadline->endOfDay());
    }
}
