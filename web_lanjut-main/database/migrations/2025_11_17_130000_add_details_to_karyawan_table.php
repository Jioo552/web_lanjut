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
        Schema::table('karyawan', function (Blueprint $table) {
            $table->text('alamat')->nullable()->after('telepon');
            $table->string('tempat_lahir')->nullable()->after('alamat');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->date('masuk_at')->nullable()->after('tanggal_lahir');
            $table->string('nomor_ktp')->nullable()->after('masuk_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropColumn(['alamat', 'tempat_lahir', 'tanggal_lahir', 'masuk_at', 'nomor_ktp']);
        });
    }
};
