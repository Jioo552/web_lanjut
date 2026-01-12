<?php

namespace Database\Factories;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukFactory extends Factory
{
    protected $model = Produk::class;

    public function definition()
    {
        $kats = ['Elektronik','Pakaian','Aksesoris','Rumah Tangga','Makanan'];
        $hasPromo = $this->faker->boolean(30);
        return [
            'nama_produk' => $this->faker->words(3, true),
            'kategori' => $this->faker->randomElement($kats),
            'harga' => $this->faker->numberBetween(10000, 500000),
            'stok' => $this->faker->numberBetween(0, 50),
            'foto' => null,
            'deskripsi' => $this->faker->paragraph(),
            'status' => 'Tersedia',
            'promo_percent' => $hasPromo ? $this->faker->numberBetween(5,50) : null,
            'is_new' => $this->faker->boolean(20),
        ];
    }
}
