<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'distance_km',
        'min_km',
        'max_km',
        'base_price',
        'description'
    ];

    protected $casts = [
        'distance_km' => 'integer',
        'min_km' => 'integer',
        'max_km' => 'integer',
        'base_price' => 'decimal:2',
    ];

    /**
     * Get shipping price for a specific type and distance
     */
    public static function getPrice($type, $distance_km)
    {
        $rate = self::where('type', $type)
            ->where('distance_km', '<=', $distance_km)
            ->orderBy('distance_km', 'desc')
            ->first();

        return $rate ? $rate->base_price : 0;
    }

    /**
     * Get all available rates for a type
     */
    public static function getAvailableDistances($type)
    {
        return self::where('type', $type)
            ->orderBy('distance_km')
            ->get();
    }
}
