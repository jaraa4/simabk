<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    protected $fillable = ['quiz_id', 'warga_belajar_id', 'nilai', 'status', 'jawaban_benar', 'total_soal', 'tab_switch_count'];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function wargaBelajar()
    {
        return $this->belongsTo(WargaBelajar::class);
    }

    public function answers()
    {
        return $this->hasMany(QuizAnswer::class);
    }
}
