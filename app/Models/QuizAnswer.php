<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAnswer extends Model
{
    protected $fillable = ['quiz_result_id', 'quiz_question_id', 'jawaban_teks', 'skor'];

    public function quizResult()
    {
        return $this->belongsTo(QuizResult::class);
    }

    public function quizQuestion()
    {
        return $this->belongsTo(QuizQuestion::class);
    }
}
