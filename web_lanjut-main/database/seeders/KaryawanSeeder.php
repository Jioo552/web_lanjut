<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now('Asia/Jakarta')->toDateString();

        $data = [
            ['kode_karyawan' => 'K001','nama' => 'Andi Wijaya','jabatan' => 'Karyawan','gaji_pokok' => 80000,'email' => 'andi@example.com','telepon' => '081234567890','alamat' => 'Jl. Merdeka No.1, Jakarta','tempat_lahir' => 'Jakarta','tanggal_lahir' => '1990-05-10','masuk_at' => '2022-01-02','nomor_ktp' => '317xxxxxxxxxxxx','status' => true,'created_at'=>$now,'updated_at'=>$now],
            ['kode_karyawan' => 'K002','nama' => 'Siti Aminah','jabatan' => 'Supervisor','gaji_pokok' => 120000,'email' => 'siti@example.com','telepon' => '089876543210','alamat' => 'Jl. Panglima Polim No.5, Bandung','tempat_lahir' => 'Bandung','tanggal_lahir' => '1988-03-21','masuk_at' => '2021-07-15','nomor_ktp' => '327xxxxxxxxxxxx','status' => true,'created_at'=>$now,'updated_at'=>$now],
            ['kode_karyawan' => 'K003','nama' => 'Budi Santoso','jabatan' => 'Manager','gaji_pokok' => 250000,'email' => 'budi@example.com','telepon' => '082112345678','alamat' => 'Jl. Sudirman No.10, Surabaya','tempat_lahir' => 'Surabaya','tanggal_lahir' => '1985-11-02','masuk_at' => '2020-09-01','nomor_ktp' => '357xxxxxxxxxxxx','status' => true,'created_at'=>$now,'updated_at'=>$now],
        ];

        DB::table('karyawan')->insertOrIgnore($data);
    }
}
