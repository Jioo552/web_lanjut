<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    /**
     * Menampilkan halaman absensi (gabungan absensi hari ini + daftar karyawan)
     */
    public function index()
    {
        // Gunakan waktu Indonesia dengan fallback
        try {
            $today = Carbon::now('Asia/Jakarta')->toDateString();
        } catch (\Exception $e) {
            $today = now()->toDateString(); // Fallback ke server time
        }
        
        // Data absensi hari ini
        $absensiHariIni = Absensi::with('karyawan')
            ->where('tanggal', $today)
            ->get()
            ->sortBy(function($absensi) {
                return $absensi->karyawan->kode_karyawan ?? 'ZZZ';
            });

        // Data semua karyawan aktif untuk daftar
        $karyawan = Karyawan::where('status', true)
            ->orderBy('kode_karyawan')
            ->get();

        // GENERATE KODE OTOMATIS
        $lastKaryawan = Karyawan::orderBy('id', 'desc')->first();
        $nextKode = 'K001'; // Default
        
        if ($lastKaryawan) {
            $lastNumber = (int) substr($lastKaryawan->kode_karyawan, 1);
            $nextKode = 'K' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        }

        return view('absensi.index', compact('absensiHariIni', 'karyawan', 'nextKode'));
    }

    /**
     * Update absensi per karyawan
     */
    public function updateAbsensi(Request $request)
    {
        $request->validate([
            'absensi' => 'required|array',
            'absensi.*.status' => 'required|in:Hadir,Terlambat,Izin,Sakit,Cuti,Alpha',
            'absensi.*.keterangan' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            // Gunakan timezone Indonesia
            $today = Carbon::now('Asia/Jakarta')->toDateString();
            $updatedCount = 0;

            foreach ($request->absensi as $karyawanId => $data) {
                // Cek apakah karyawan ada
                $karyawan = Karyawan::find($karyawanId);
                if (!$karyawan) continue;

                // Cek apakah sudah ada absensi hari ini
                $absensi = Absensi::where('karyawan_id', $karyawanId)
                    ->where('tanggal', $today)
                    ->first();

                if ($absensi) {
                    // Update absensi yang sudah ada
                    $absensi->update([
                        'status' => $data['status'],
                        'keterangan' => $data['keterangan'] ?? null,
                        'jam_masuk' => $data['status'] === 'Hadir' || $data['status'] === 'Terlambat' ? ($absensi->jam_masuk ?? Carbon::now('Asia/Jakarta')->toTimeString()) : null,
                    ]);
                } else {
                    // Buat absensi baru
                    Absensi::create([
                        'karyawan_id' => $karyawanId,
                        'tanggal' => $today,
                        'jam_masuk' => $data['status'] === 'Hadir' || $data['status'] === 'Terlambat' ? Carbon::now('Asia/Jakarta')->toTimeString() : null,
                        'status' => $data['status'],
                        'keterangan' => $data['keterangan'] ?? null,
                    ]);
                }
                $updatedCount++;
            }

            DB::commit();

            return back()->with('success', "Berhasil update absensi untuk $updatedCount karyawan.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Proses absensi MASAL untuk semua karyawan
     */
    public function absenSemua(Request $request)
    {
        $request->validate([
            'status' => 'required|in:Hadir,Izin,Sakit,Cuti,Alpha',
            'keterangan' => 'nullable|string|max:500',
        ]);

        // Gunakan waktu Indonesia dengan fallback
        try {
            $today = Carbon::now('Asia/Jakarta')->toDateString();
            $nowTime = Carbon::now('Asia/Jakarta')->toTimeString();
        } catch (\Exception $e) {
            $today = now()->toDateString();
            $nowTime = now()->toTimeString();
        }

        DB::beginTransaction();

        try {
            // Ambil semua karyawan aktif
            $semuaKaryawan = Karyawan::where('status', true)->get();
            $countSuccess = 0;

            foreach ($semuaKaryawan as $karyawan) {
                // Cek apakah sudah ada absensi hari ini
                $existingAbsensi = Absensi::where('karyawan_id', $karyawan->id)
                    ->where('tanggal', $today)
                    ->first();

                if (!$existingAbsensi) {
                    // Buat absensi baru
                    Absensi::create([
                        'karyawan_id' => $karyawan->id,
                        'tanggal' => $today,
                        'jam_masuk' => $request->status === 'Hadir' ? $nowTime : null,
                        'status' => $request->status,
                        'keterangan' => $request->keterangan ?: $this->getKeteranganDefault($request->status)
                    ]);
                    $countSuccess++;
                }
            }

            DB::commit();

            if ($countSuccess > 0) {
                return back()->with('success', "Berhasil absen $countSuccess karyawan dengan status: " . $request->status);
            } else {
                return back()->with('info', 'Semua karyawan sudah melakukan absensi hari ini.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reset absensi hari ini
     */
    public function resetAbsensi()
    {
        DB::beginTransaction();

        try {
            // Gunakan waktu Indonesia dengan fallback
            try {
                $today = Carbon::now('Asia/Jakarta')->toDateString();
            } catch (\Exception $e) {
                $today = now()->toDateString();
            }

            $deleted = Absensi::where('tanggal', $today)->delete();

            DB::commit();

            if ($deleted > 0) {
                return back()->with('success', "Berhasil menghapus $deleted data absensi hari ini.");
            } else {
                return back()->with('info', 'Tidak ada data absensi hari ini.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Keterangan default berdasarkan status
     */
    private function getKeteranganDefault($status)
    {
        $keterangan = [
            'Hadir' => 'Hadir',
            'Terlambat' => 'Terlambat',
            'Izin' => 'Izin',
            'Sakit' => 'Sakit',
            'Cuti' => 'Cuti',
            'Alpha' => 'Alpha'
        ];

        return $keterangan[$status] ?? 'Tidak ada keterangan';
    }

    /**
     * Tambah karyawan baru
     */
    public function tambahKaryawan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'gaji_pokok' => 'required|numeric|min:0',
            'email' => 'required|email|unique:karyawan',
            'telepon' => 'required|string|max:15',
            'alamat' => 'nullable|string|max:2000',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
        ]);

        // GENERATE KODE OTOMATIS
        $lastKaryawan = Karyawan::orderBy('id', 'desc')->first();
        $nextNumber = $lastKaryawan ? (int) substr($lastKaryawan->kode_karyawan, 1) + 1 : 1;
        $kodeKaryawan = 'K' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        Karyawan::create([
            'kode_karyawan' => $kodeKaryawan,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'gaji_pokok' => $request->gaji_pokok,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            // set masuk_at otomatis ke tanggal sekarang (Asia/Jakarta)
            'masuk_at' => \Carbon\Carbon::now('Asia/Jakarta')->toDateString(),
            'status' => true,
        ]);

        return back()->with('success', 'Karyawan ' . $request->nama . ' berhasil ditambahkan dengan kode: ' . $kodeKaryawan);
    }

    /**
     * Update karyawan
     */
    public function updateKaryawan(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:karyawan,id',
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'gaji_pokok' => 'required|numeric|min:0',
            'email' => 'required|email|unique:karyawan,email,' . $request->id,
            'telepon' => 'required|string|max:15',
            'alamat' => 'nullable|string|max:2000',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'status' => 'required|boolean',
        ]);

        $karyawan = Karyawan::findOrFail($request->id);
        
        $karyawan->update([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'gaji_pokok' => $request->gaji_pokok,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Karyawan ' . $request->nama . ' berhasil diupdate.');
    }

    /**
     * Hapus karyawan
     */
    public function hapusKaryawan($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();

        return back()->with('success', 'Karyawan berhasil dihapus.');
    }

    /**
     * Cetak slip gaji karyawan
     */
    public function cetakSlipGaji($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        
        // Ambil periode berdasarkan absensi yang ada
        $absensiBulanIni = Absensi::where('karyawan_id', $id)
            ->where('status', 'Hadir')
            ->orderBy('tanggal')
            ->get();

        // Tentukan periode berdasarkan tanggal absensi
        if ($absensiBulanIni->count() > 0) {
            $tanggalAwal = $absensiBulanIni->first()->tanggal;
            $tanggalAkhir = $absensiBulanIni->last()->tanggal;
        } else {
            // Jika tidak ada absensi, gunakan periode bulan ini
            $tanggalAwal = now()->startOfMonth();
            $tanggalAkhir = now();
        }

        $jumlahHariHadir = $absensiBulanIni->count();
        
        // Hitung gaji (gaji pokok adalah gaji per hari, langsung dikalikan jumlah hari hadir)
        $totalGaji = $karyawan->gaji_pokok * $jumlahHariHadir;

        // Format tanggal kehadiran
        $tanggalKehadiran = $absensiBulanIni->map(function($absensi) {
            return [
                'hari' => $absensi->tanggal->translatedFormat('l'),
                'tanggal' => $absensi->tanggal->format('d/m/Y')
            ];
        });

        return view('absensi.slip-gaji', compact(
            'karyawan',
            'jumlahHariHadir',
            'totalGaji',
            'tanggalKehadiran',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }

    /**
     * Return karyawan data as JSON for modals (lihat / edit)
     */
    public function getKaryawan($id)
    {
        $karyawan = Karyawan::findOrFail($id);

        return response()->json([
            'id' => $karyawan->id,
            'kode_karyawan' => $karyawan->kode_karyawan,
            'nama' => $karyawan->nama,
            'jabatan' => $karyawan->jabatan,
            'departemen' => $karyawan->departemen,
            'gaji_pokok' => $karyawan->gaji_pokok,
            'email' => $karyawan->email,
            'telepon' => $karyawan->telepon,
            'alamat' => $karyawan->alamat,
            'tempat_lahir' => $karyawan->tempat_lahir,
            'tanggal_lahir' => optional($karyawan->tanggal_lahir)->toDateString(),
            'masuk_at' => optional($karyawan->masuk_at)->toDateString(),
            'nomor_ktp' => $karyawan->nomor_ktp,
            'status' => (bool) $karyawan->status,
        ]);
    }
}