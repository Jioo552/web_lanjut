<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class UpdateProdukSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'nama_produk' => 'Batik Tulis Pekalongan',
                'kategori' => 'Pakaian',
                'harga' => 850000,
                'stok' => 10,
                'deskripsi' => 'Batik tulis tradisional Pekalongan dengan motif klasik, dibuat dengan pewarna alami.',
            ],
            [
                'nama_produk' => 'Rendang Daging Padang',
                'kategori' => 'Makanan',
                'harga' => 150000,
                'stok' => 20,
                'deskripsi' => 'Rendang daging sapi asli Padang, dibuat dengan bumbu rempah pilihan. Berat 500gr.',
            ],
            [
                'nama_produk' => 'Kerajinan Kayu Jepara',
                'kategori' => 'Kerajinan',
                'harga' => 1200000,
                'stok' => 5,
                'deskripsi' => 'Ukiran kayu jati khas Jepara dengan motif bunga, hasil karya pengrajin lokal.',
            ],
            [
                'nama_produk' => 'Kopi Aceh Gayo',
                'kategori' => 'Minuman',
                'harga' => 125000,
                'stok' => 30,
                'deskripsi' => 'Kopi Arabika Gayo premium, dipetik dan disangrai dengan metode tradisional. Berat 250gr.',
            ],
            [
                'nama_produk' => 'Tenun Ikat Lombok',
                'kategori' => 'Pakaian',
                'harga' => 750000,
                'stok' => 8,
                'deskripsi' => 'Kain tenun ikat tradisional Lombok dengan motif geometris, hasil tenunan tangan.',
            ],
            [
                'nama_produk' => 'Sambal Roa Manado',
                'kategori' => 'Makanan',
                'harga' => 85000,
                'stok' => 25,
                'deskripsi' => 'Sambal ikan roa khas Manado, pedas dan gurih. Berat 250gr.',
            ],
            [
                'nama_produk' => 'Songket Palembang',
                'kategori' => 'Pakaian',
                'harga' => 2500000,
                'stok' => 3,
                'deskripsi' => 'Kain songket Palembang dengan benang emas asli, motif bunga tabur.',
            ],
            [
                'nama_produk' => 'Dodol Betawi',
                'kategori' => 'Makanan',
                'harga' => 45000,
                'stok' => 40,
                'deskripsi' => 'Dodol tradisional Betawi dengan berbagai varian rasa. Berat 500gr.',
            ],
            [
                'nama_produk' => 'Tas Rajut Bali',
                'kategori' => 'Aksesoris',
                'harga' => 275000,
                'stok' => 15,
                'deskripsi' => 'Tas rajut handmade dari Bali, terbuat dari bahan alami ramah lingkungan.',
            ],
            [
                'nama_produk' => 'Tempe Malang',
                'kategori' => 'Makanan',
                'harga' => 15000,
                'stok' => 50,
                'deskripsi' => 'Tempe organik khas Malang, dibuat dengan kedelai pilihan. Berat 500gr.',
            ],
            [
                'nama_produk' => 'Keris Surakarta',
                'kategori' => 'Seni',
                'harga' => 5000000,
                'stok' => 2,
                'deskripsi' => 'Keris pusaka buatan empu Surakarta dengan pamor klasik.',
            ],
            [
                'nama_produk' => 'Gula Aren Bandung',
                'kategori' => 'Makanan',
                'harga' => 35000,
                'stok' => 45,
                'deskripsi' => 'Gula aren asli dari pegunungan Bandung. Berat 500gr.',
            ]
        ];

        // Truncate the existing products first
        Produk::truncate();

        // Insert the new products
        foreach ($products as $product) {
            Produk::create($product);
        }
    }
}