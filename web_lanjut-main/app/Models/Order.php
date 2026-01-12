<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'total', 'status', 'payment_method', 'shipping_address', 'meta',
        'shipping_method', 'distance_km', 'recipient_name', 'phone', 'city', 'postal_code', 'shipping_cost', 'delivery_status'
    ];

    protected $casts = [
        'meta' => 'array',
        'shipping_cost' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
