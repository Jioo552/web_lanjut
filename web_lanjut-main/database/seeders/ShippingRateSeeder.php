<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ShippingRate;

class ShippingRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
    {
        // Clear existing data
        ShippingRate::truncate();

        // --- In-city shipping rates (Dalam Kota - TETAP) ---
        ShippingRate::create([
            'type' => 'in_city',
            'distance_km' => 5,
            'base_price' => 20000,
            'description' => 'Pengiriman dalam kota hingga 5 km'
        ]);

        ShippingRate::create([
            'type' => 'in_city',
            'distance_km' => 10,
            'base_price' => 40000,
            'description' => 'Pengiriman dalam kota hingga 10 km'
        ]);

        ShippingRate::create([
            'type' => 'in_city',
            'distance_km' => 15,
            'base_price' => 60000,
            'description' => 'Pengiriman dalam kota hingga 15 km'
        ]);

        ShippingRate::create([
            'type' => 'in_city',
            'distance_km' => 20,
            'base_price' => 80000,
            'description' => 'Pengiriman dalam kota hingga 20 km'
        ]);

        ShippingRate::create([
            'type' => 'in_city',
            'distance_km' => 25,
            'base_price' => 100000,
            'description' => 'Pengiriman dalam kota hingga 25 km'
        ]);

        ShippingRate::create([
            'type' => 'in_city',
            'distance_km' => 30,
            'base_price' => 120000,
            'description' => 'Pengiriman dalam kota hingga 30 km'
        ]);

        // --- Out-of-city shipping rates (Luar Kota - DIUBAH) ---
        ShippingRate::create([
            'type' => 'out_city',
            'distance_km' => 80,
            'base_price' => 200000,
            'description' => 'Pengiriman luar kota hingga 80 km'
        ]);

        ShippingRate::create([
            'type' => 'out_city',
            'distance_km' => 100,
            'base_price' => 250000,
            'description' => 'Pengiriman luar kota hingga 100 km'
        ]);

        ShippingRate::create([
            'type' => 'out_city',
            'distance_km' => 120,
            'base_price' => 300000,
            'description' => 'Pengiriman luar kota hingga 120 km'
        ]);

        ShippingRate::create([
            'type' => 'out_city',
            'distance_km' => 150,
            'base_price' => 375000,
            'description' => 'Pengiriman luar kota hingga 150 km'
        ]);

        ShippingRate::create([
            'type' => 'out_city',
            'distance_km' => 200,
            'base_price' => 500000,
            'description' => 'Pengiriman luar kota hingga 200 km'
        ]);
    }
}
