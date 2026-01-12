<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';
    
    protected $fillable = [
        'kode_karyawan',
        'nama',
        'jabatan',
        'departemen',
        'gaji_pokok',
        'email',
        'telepon',
        'foto',
        'status',
        // New fields
        'alamat',
        'tempat_lahir',
        'tanggal_lahir',
        'masuk_at',
        'nomor_ktp',
    ];

    protected $casts = [
        'masuk_at' => 'date',
        'tanggal_lahir' => 'date',
        'gaji_pokok' => 'decimal:2',
        'status' => 'boolean',
    ];

    // Relasi ke absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    // Scope untuk karyawan aktif
    public function scopeAktif($query)
    {
        return $query->where('status', true);
    }

    // Format gaji pokok
    public function getGajiPokokFormattedAttribute()
    {
        return 'Rp' . number_format($this->gaji_pokok, 0, ',', '.');
    }

    // Status badge
    public function getStatusBadgeAttribute()
    {
        return $this->status ? 
            '<span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">Aktif</span>' :
            '<span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">Non-Aktif</span>';
    }



     // Daftar jabatan yang tersedia
public static function getJabatanOptions()
    {
        return [
            'Karyawan',
            'Manager',
            'Supervisor',
            'Staff',
            'Admin',
            'HRD',
            'Accounting',
            'Operator',
            'Teknisi',
        ];
    }
}