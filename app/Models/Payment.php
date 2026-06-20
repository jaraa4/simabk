<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'invoice_id', 'payment_method', 'amount_paid', 'paid_at', 'payment_details'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'payment_details' => 'array',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
