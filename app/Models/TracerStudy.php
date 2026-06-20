<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TracerStudy extends Model
{
    protected $fillable = [
        'user_id', 'graduation_year', 'current_status', 'company_name', 'position', 'income'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
