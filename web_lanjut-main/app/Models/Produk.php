<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_produk', 'kategori', 'harga', 'stok', 'foto', 'deskripsi', 'status', 'promo_percent', 'is_new', 'low_stock_threshold'
    ];

    protected $casts = [
        'stok' => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    // Helper: is this product considered low stock?
    public function isLowStock(): bool
    {
        $threshold = $this->low_stock_threshold ?? 5;
        return (int)$this->stok <= (int)$threshold;
    }

    // Accessor for convenience in Blade: $produk->is_low_stock
    public function getIsLowStockAttribute()
    {
        return $this->isLowStock();
    }
}
