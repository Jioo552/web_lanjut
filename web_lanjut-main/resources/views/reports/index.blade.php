<x-app-layout>
    {{-- HEADER --}}
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Laporan Penjualan') }}
            </h2>
            
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-full font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- FILTER SECTION --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Filter Laporan
                </h3>

                <form method="GET" action="{{ route('reports.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        {{-- Tipe Laporan --}}
                        <div>
                            <label for="report_type" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase mb-2">Tipe Laporan</label>
                            <select name="report_type" id="report_type" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="monthly" @selected($reportType === 'monthly')>Laporan Bulanan</option>
                                <option value="daily" @selected($reportType === 'daily')>Laporan Harian</option>
                                <option value="yearly" @selected($reportType === 'yearly')>Laporan Tahunan</option>
                            </select>
                        </div>

                        {{-- Tahun --}}
                        <div>
                            <label for="year" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase mb-2">Tahun</label>
                            <select name="year" id="year" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                @foreach($availableYears as $y)
                                    <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Bulan (hanya untuk daily) --}}
                        @if($reportType === 'daily')
                            <div>
                                <label for="month" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase mb-2">Bulan</label>
                                <select name="month" id="month" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    @foreach(range(1, 12) as $m)
                                        <option value="{{ $m }}" @selected($month == $m)>
                                            @php
                                                $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                            @endphp
                                            {{ $months[$m] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        {{-- Tombol Print --}}
                        <div class="flex items-end">
                            <a href="{{ route('reports.print', ['report_type' => $reportType, 'month' => $month, 'year' => $year]) }}" target="_blank" class="w-full px-4 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition ease-in-out duration-150 flex items-center justify-center gap-2">
                                
                                Print
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- TITLE & SUMMARY CARDS --}}
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">{{ $title }}</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    {{-- Total Orders --}}
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 rounded-lg p-6 border border-blue-200 dark:border-blue-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-blue-600 dark:text-blue-400">Total Pesanan</p>
                                <p class="text-3xl font-bold text-blue-900 dark:text-blue-100 mt-1">{{ $totals['orders'] }}</p>
                            </div>
                            <svg class="w-12 h-12 text-blue-200 dark:text-blue-800" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 3H3z"></path>
                            </svg>
                        </div>
                    </div>

                    {{-- Total Revenue --}}
                    <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 rounded-lg p-6 border border-green-200 dark:border-green-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-green-600 dark:text-green-400">Total Pendapatan</p>
                                <p class="text-2xl font-bold text-green-900 dark:text-green-100 mt-1">Rp {{ number_format($totals['revenue'], 0, ',', '.') }}</p>
                            </div>
                            <svg class="w-12 h-12 text-green-200 dark:text-green-800" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>

                    {{-- Total Shipping --}}
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 rounded-lg p-6 border border-purple-200 dark:border-purple-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-purple-600 dark:text-purple-400">Total Ongkos Kirim</p>
                                <p class="text-2xl font-bold text-purple-900 dark:text-purple-100 mt-1">Rp {{ number_format($totals['shipping'], 0, ',', '.') }}</p>
                            </div>
                            <svg class="w-12 h-12 text-purple-200 dark:text-purple-800" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                                <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"></path>
                            </svg>
                        </div>
                    </div>

                    {{-- Profit --}}
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/20 dark:to-orange-900/10 rounded-lg p-6 border border-orange-200 dark:border-orange-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-orange-600 dark:text-orange-400">Total Keuntungan</p>
                                <p class="text-2xl font-bold text-orange-900 dark:text-orange-100 mt-1">Rp {{ number_format($totals['revenue'] - $totals['shipping'], 0, ',', '.') }}</p>
                            </div>
                            <svg class="w-12 h-12 text-orange-200 dark:text-orange-800" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V9.414l-4.293 4.293a1 1 0 01-1.414-1.414L13.586 8H12z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CHART SECTION --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Grafik Pendapatan
                </h3>
                
                <div class="relative h-96">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            {{-- TABLE SECTION --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        Rekapitulasi {{ $title }}
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-600">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-gray-900 dark:text-white">
                                    @if($reportType === 'daily')
                                        Tanggal
                                    @elseif($reportType === 'monthly')
                                        Bulan
                                    @else
                                        Tahun
                                    @endif
                                </th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-900 dark:text-white">Jumlah Pesanan</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-900 dark:text-white">Total Pendapatan</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-900 dark:text-white">Ongkos Kirim</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-900 dark:text-white">Keuntungan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($tableData as $item)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                                        @if($reportType === 'daily')
                                            {{ \Carbon\Carbon::parse($item->date)->translatedFormat('l, d F Y') }}
                                        @elseif($reportType === 'monthly')
                                            @php
                                                $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                            @endphp
                                            {{ $months[$item->month] }}
                                        @else
                                            {{ $item->year }}
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right text-gray-600 dark:text-gray-400">{{ $item->total_orders }}</td>
                                    <td class="px-6 py-4 text-right font-medium text-gray-900 dark:text-gray-100">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right text-gray-600 dark:text-gray-400">Rp {{ number_format($item->total_shipping, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right font-semibold text-green-600 dark:text-green-400">Rp {{ number_format($item->total_revenue - $item->total_shipping, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                        Tidak ada data untuk periode ini
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- Chart.js Script --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartCanvas = document.getElementById('revenueChart');
        if (chartCanvas) {
            const ctx = chartCanvas.getContext('2d');
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartData['labels']),
                    datasets: [{
                        label: 'Pendapatan',
                        data: @json($chartData['revenues']),
                        borderColor: '#4F46E5',
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#4F46E5',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 7,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            padding: 50,
                            labels: {
                                font: { size: 15 },
                                padding: 25,
                                usePointStyle: true,
                                boxHeight: 12,
                            }
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                            }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>
