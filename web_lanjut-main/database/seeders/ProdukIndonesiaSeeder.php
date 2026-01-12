<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProdukIndonesiaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now('Asia/Jakarta')->toDateTimeString();

        $items = [
            ['nama_produk' => 'Batik Pekalongan', 'kategori' => 'Fashion', 'harga' => 150000, 'stok' => 20, 'deskripsi' => 'Kain batik motif khas Pekalongan', 'foto' => null, 'status' => 'Tersedia','created_at'=>$now,'updated_at'=>$now],
            ['nama_produk' => 'Kecap Manis Cap Bango', 'kategori' => 'Bumbu', 'harga' => 12000, 'stok' => 50, 'deskripsi' => 'Kecap manis kualitas Indonesia', 'foto' => null, 'status' => 'Tersedia','created_at'=>$now,'updated_at'=>$now],
            ['nama_produk' => 'Kopi Luwak Robusta', 'kategori' => 'Minuman', 'harga' => 75000, 'stok' => 15, 'deskripsi' => 'Kopi lokal pilihan', 'foto' => null, 'status' => 'Tersedia','created_at'=>$now,'updated_at'=>$now],
            ['nama_produk' => 'Sambal Terasi', 'kategori' => 'Bumbu', 'harga' => 18000, 'stok' => 40, 'deskripsi' => 'Sambal terasi pedas khas Nusantara', 'foto' => null, 'status' => 'Tersedia','created_at'=>$now,'updated_at'=>$now],
            ['nama_produk' => 'Sepatu Anyaman Tradisional', 'kategori' => 'Kerajinan', 'harga' => 85000, 'stok' => 10, 'deskripsi' => 'Kerajinan anyaman dari rotan', 'foto' => null, 'status' => 'Tersedia','created_at'=>$now,'updated_at'=>$now],
        ];

        DB::table('produks')->insertOrIgnore($items);
    }
}
