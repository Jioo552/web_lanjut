<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Update products with Indonesian items
        // Existing / older seed (if present)
        if (class_exists(\Database\Seeders\UpdateProdukSeeder::class)) {
            $this->call(\Database\Seeders\UpdateProdukSeeder::class);
        }

        // New seeders: karyawan and produk examples
        $this->call(\Database\Seeders\KaryawanSeeder::class);
        $this->call(\Database\Seeders\ProdukIndonesiaSeeder::class);
        
        // Shipping rates seeder
        $this->call(\Database\Seeders\ShippingRateSeeder::class);
    }
}
