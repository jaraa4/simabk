<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounselingSession extends Model
{
    protected $fillable = [
        'siswa_id', 'guru_id', 'subject', 'scheduled_at', 'status', 'is_anonymous'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'is_anonymous' => 'boolean',
    ];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function messages()
    {
        return $this->hasMany(CounselingMessage::class);
    }
}
