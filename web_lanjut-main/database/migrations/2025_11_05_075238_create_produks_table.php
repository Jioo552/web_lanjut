<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('produks', function (Blueprint $table) {
        $table->id(); // Laravel menggunakan 'id' sebagai primary key default
        $table->string('nama_produk');
        $table->string('kategori')->nullable();
        $table->decimal('harga', 10, 0); // Harga maksimal 10 digit, 0 di belakang koma
        $table->integer('stok')->default(0);
        $table->string('foto')->nullable();
        $table->text('deskripsi')->nullable();
        $table->string('status')->default('Tersedia');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
