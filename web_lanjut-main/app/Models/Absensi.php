<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';
    
    protected $fillable = [
        'karyawan_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relasi ke karyawan
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    // Scope untuk absensi hari ini
    public function scopeHariIni($query)
    {
        return $query->where('tanggal', today());
    }

    // Status badge
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'Hadir' => 'bg-green-100 text-green-800',
            'Terlambat' => 'bg-yellow-100 text-yellow-800',
            'Izin' => 'bg-blue-100 text-blue-800',
            'Sakit' => 'bg-orange-100 text-orange-800',
            'Cuti' => 'bg-purple-100 text-purple-800',
            'Alpha' => 'bg-red-100 text-red-800',
        ];

        $color = $badges[$this->status] ?? 'bg-gray-100 text-gray-800';
        
        return '<span class="text-xs font-medium px-2.5 py-0.5 rounded ' . $color . '">' . $this->status . '</span>';
    }
}