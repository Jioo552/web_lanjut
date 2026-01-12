<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['in_city', 'out_city']); // in_city = dalam kota, out_city = luar kota
            $table->integer('distance_km'); // distance in km
            $table->integer('min_km')->nullable(); // min km range
            $table->integer('max_km')->nullable(); // max km range
            $table->decimal('base_price', 12, 2); // base price for this distance
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->unique(['type', 'distance_km']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('shipping_rates');
    }
};
