<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_method')->nullable()->default('pickup'); // pickup, in_city, out_city
            $table->integer('distance_km')->nullable(); // distance in km for delivery
            $table->string('recipient_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->decimal('shipping_cost', 12, 2)->default(0); // actual shipping cost
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_method', 'distance_km', 'recipient_name', 'phone', 'city', 'postal_code', 'shipping_cost']);
        });
    }
};
