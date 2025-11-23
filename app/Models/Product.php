<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'stock', 
        'image', 'category_id', 'is_active'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Method untuk mengurangi stock dengan safety check
    public function reduceStock($quantity)
    {
        if ($this->stock < $quantity) {
            throw new \Exception("Stok produk {$this->name} tidak mencukupi");
        }

        $this->decrement('stock', $quantity);
        return $this;
    }

    // Method untuk menambah stock (jika ada cancel order)
    public function increaseStock($quantity)
    {
        $this->increment('stock', $quantity);
        return $this;
    }

    // Scope untuk produk yang aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope untuk produk dengan stock tersedia
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }
}