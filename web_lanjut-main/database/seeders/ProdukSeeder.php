<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create some sample products
        Produk::factory()->count(18)->create();

        // add a few deterministic ones for testing
        Produk::create([
            'nama_produk' => 'Kursi Ergonomis',
            'kategori' => 'Rumah Tangga',
            'harga' => 750000,
            'stok' => 12,
            'deskripsi' => 'Kursi nyaman untuk kerja lama.',
            'promo_percent' => 20,
            'is_new' => false,
        ]);

        Produk::create([
            'nama_produk' => 'Headset Gaming X',
            'kategori' => 'Elektronik',
            'harga' => 350000,
            'stok' => 6,
            'deskripsi' => 'Suara jernih, mic noise-cancelling.',
            'promo_percent' => null,
            'is_new' => true,
        ]);
    }
}
