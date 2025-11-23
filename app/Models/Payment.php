<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'payment_method', 'amount', 'status',
        'transaction_id', 'payment_proof', 'qris_url', 
        'qris_reference', 'expired_at'
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'amount' => 'decimal:2'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Cek apakah payment sudah expired
    public function isExpired()
    {
        return $this->expired_at && $this->expired_at->isPast();
    }
}