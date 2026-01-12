<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $karyawan->nama }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            @page {
                margin: 0.5cm;
                size: A4 portrait;
            }
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
        }
        body {
            font-family: 'Arial', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    {{-- Tombol Print --}}
    <div class="no-print fixed top-4 right-4">
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium shadow-lg">
             Cetak Slip Gaji
        </button>
        <button onclick="window.close()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium shadow-lg ml-2">
             Tutup
        </button>
    </div>

    {{-- Konten Slip Gaji --}}
    <div class="max-w-2xl mx-auto bg-white p-8 my-8 shadow-lg border border-gray-300">
        {{-- Header --}}
        <div class="text-center mb-8 border-b-2 border-gray-300 pb-4">
            <h1 class="text-2xl font-bold text-gray-800">INFORMASI TOKO</h1>
            <p class="text-lg font-semibold text-gray-700">toko mas amba</p>
            <p class="text-gray-600">jomokerto</p>
            <p class="text-gray-600">Telp: 0859999</p>
        </div>

        {{-- Data Karyawan --}}
        <div class="mb-6 border-b border-gray-300 pb-4">
            <h2 class="text-xl font-bold text-gray-800 mb-4">DATA KARYAWAN</h2>
            <table class="w-full text-sm">
                <tr>
                    <td class="font-semibold text-gray-700 py-1 w-1/3">ID Karyawan:</td>
                    <td class="text-gray-900 py-1">{{ $karyawan->kode_karyawan }}</td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-1">Nama:</td>
                    <td class="text-gray-900 py-1">{{ $karyawan->nama }}</td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-1">Jabatan:</td>
                    <td class="text-gray-900 py-1">{{ $karyawan->jabatan }}</td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-1">Departemen:</td>
                    <td class="text-gray-900 py-1">{{ $karyawan->departemen }}</td>
                </tr>
            </table>
        </div>

        {{-- Informasi Gaji --}}
        <div class="mb-6 border-b border-gray-300 pb-4">
            <table class="w-full text-sm">
                <tr>
                    <td class="font-semibold text-gray-700 py-2 w-1/2">Gaji Pokok</td>
                    <td class="text-gray-900 py-2 font-semibold">Rp {{ number_format($karyawan->gaji_pokok, 0, ',', '.') }}/hari</td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-2">Jumlah Hari Hadir</td>
                    <td class="text-gray-900 py-2 font-semibold">{{ $jumlahHariHadir }} hari</td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-2">Total Gaji</td>
                    <td class="text-gray-900 py-2 font-semibold text-lg">Rp {{ number_format($totalGaji, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        {{-- Periode --}}
        <div class="mb-6 border-b border-gray-300 pb-4">
            <table class="w-full text-sm">
                <tr>
                    <td class="font-semibold text-gray-700 py-1 w-1/3">Periode:</td>
                    <td class="text-gray-900 py-1">
                        {{ \Carbon\Carbon::parse($tanggalAwal)->translatedFormat('d F Y') }} - 
                        {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') }}
                    </td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-1">Status:</td>
                    <td class="text-gray-900 py-1">
                        @if($karyawan->status)
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Aktif</span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Non-Aktif</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        {{-- Tanggal Kehadiran --}}
        @if($jumlahHariHadir > 0)
        <div class="mb-6 border-b border-gray-300 pb-4">
            <div class="flex items-center mb-2">
                <span class="text-green-600 mr-2">✔</span>
                <span class="font-semibold text-gray-700">
                    Tanggal Kehadiran ({{ $jumlahHariHadir }} hari)
                </span>
            </div>
            <div class="grid grid-cols-2 gap-2 mt-2">
                @foreach($tanggalKehadiran as $kehadiran)
                <p class="text-sm text-gray-600 ml-4">{{ $kehadiran['hari'] }} : {{ $kehadiran['tanggal'] }}</p>
                @endforeach
            </div>
        </div>
        @else
        <div class="mb-6 border-b border-gray-300 pb-4">
            <div class="flex items-center mb-2">
                <span class="text-red-600 mr-2">❌</span>
                <span class="font-semibold text-gray-700">
                    Tidak ada kehadiran pada periode ini
                </span>
            </div>
        </div>
        @endif

        {{-- Keterangan --}}
        <div class="mb-6">
            <p class="text-sm text-gray-600 italic">
                * Total gaji dihitung berdasarkan: Gaji Pokok (Rp {{ number_format($karyawan->gaji_pokok, 0, ',', '.') }}/hari) × {{ $jumlahHariHadir }} hari
            </p>
        </div>

        {{-- Footer --}}
        <div class="text-center">
            <p class="text-gray-600 mb-6">Lumajang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <div class="mt-12">
                <p class="font-semibold text-gray-800 border-t-2 border-gray-300 pt-4 inline-block">Andreexx</p>
                <p class="text-gray-600">Manager HRD</p>
            </div>
        </div>
    </div>

    <script>
        // Auto print ketika halaman dibuka (opsional)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>