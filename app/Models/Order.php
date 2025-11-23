<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number', // PASTIKAN ADA
        'total_amount',
        'shipping_address',
        'phone',
        'status',
        'completed_at',
        'completed_by',
        'completion_notes'

    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    // Relasi ke user yang membuat order
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke user yang menyelesaikan order
    public function completer()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    // Relasi ke items order
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relasi ke payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Scope untuk order yang completed
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Method untuk mengecek apakah order sudah completed
    public function isCompleted()
    {
        return $this->status === 'completed';
    }
}