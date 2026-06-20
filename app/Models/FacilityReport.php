<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacilityReport extends Model
{
    protected $fillable = [
        'reporter_id', 'title', 'description', 'photo_path', 'location', 'status'
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }
}
