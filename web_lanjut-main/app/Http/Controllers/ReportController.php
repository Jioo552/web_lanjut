<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id() ?? 1;
        
        // Default: Current month
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));
        $reportType = $request->input('report_type', 'monthly'); // 'daily', 'monthly', 'yearly'
        
        // Get all years available
        $availableYears = Order::where('user_id', $userId)
                                ->selectRaw('YEAR(created_at) as year')
                                ->distinct()
                                ->orderBy('year', 'desc')
                                ->pluck('year');

        // Base query
        $query = Order::where('user_id', $userId)->where('status', 'paid');

        // Generate data based on report type
        if ($reportType === 'daily') {
            // Daily report for specific month
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
            
            $dailyData = $query->selectRaw('DATE(created_at) as date, COUNT(*) as total_orders, SUM(total) as total_revenue, SUM(shipping_cost) as total_shipping')
                               ->groupByRaw('DATE(created_at)')
                               ->orderBy('date')
                               ->get();

            $chartData = $this->generateDailyChartData($dailyData);
            $tableData = $dailyData;
            $title = "Laporan Harian - " . $this->getMonthName($month) . " " . $year;
            
        } elseif ($reportType === 'monthly') {
            // Monthly report for specific year
            $query->whereYear('created_at', $year);
            
            $monthlyData = $query->selectRaw('MONTH(created_at) as month, COUNT(*) as total_orders, SUM(total) as total_revenue, SUM(shipping_cost) as total_shipping')
                                 ->groupByRaw('MONTH(created_at)')
                                 ->orderBy('month')
                                 ->get();

            $chartData = $this->generateMonthlyChartData($monthlyData);
            $tableData = $monthlyData;
            $title = "Laporan Bulanan - " . $year;
            
        } else {
            // Yearly report
            $yearlyData = $query->selectRaw('YEAR(created_at) as year, COUNT(*) as total_orders, SUM(total) as total_revenue, SUM(shipping_cost) as total_shipping')
                                ->groupByRaw('YEAR(created_at)')
                                ->orderBy('year')
                                ->get();

            $chartData = $this->generateYearlyChartData($yearlyData);
            $tableData = $yearlyData;
            $title = "Laporan Tahunan";
        }

        // Calculate totals
        $totals = [
            'orders' => $tableData->sum('total_orders'),
            'revenue' => $tableData->sum('total_revenue'),
            'shipping' => $tableData->sum('total_shipping'),
        ];

        return view('reports.index', compact(
            'tableData',
            'chartData',
            'title',
            'totals',
            'availableYears',
            'month',
            'year',
            'reportType'
        ));
    }

    public function print(Request $request)
    {
        $userId = Auth::id() ?? 1;
        
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));
        $reportType = $request->input('report_type', 'monthly');
        
        // Get detailed order data for print
        $query = Order::where('user_id', $userId)
                       ->where('status', 'paid')
                       ->with('items');

        if ($reportType === 'daily') {
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
            $title = "Laporan Harian - " . $this->getMonthName($month) . " " . $year;
            
        } elseif ($reportType === 'monthly') {
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
            $title = "Laporan Bulanan - " . $this->getMonthName($month) . " " . $year;
            
        } else {
            $query->whereYear('created_at', $year);
            $title = "Laporan Tahunan - " . $year;
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        // Calculate summary
        $summary = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total'),
            'total_shipping' => $orders->sum('shipping_cost'),
            'avg_order_value' => $orders->count() > 0 ? round($orders->sum('total') / $orders->count(), 0) : 0,
        ];

        return view('reports.print', compact('orders', 'summary', 'title'));
    }

    private function generateDailyChartData($data)
    {
        $labels = [];
        $revenues = [];
        
        foreach ($data as $item) {
            $labels[] = Carbon::parse($item->date)->format('d/m');
            $revenues[] = (float)$item->total_revenue;
        }

        return [
            'labels' => $labels,
            'revenues' => $revenues,
        ];
    }

    private function generateMonthlyChartData($data)
    {
        $labels = [];
        $revenues = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = $this->getMonthName($i);
            
            $monthData = $data->firstWhere('month', $i);
            $revenues[] = $monthData ? (float)$monthData->total_revenue : 0;
        }

        return [
            'labels' => $labels,
            'revenues' => $revenues,
        ];
    }

    private function generateYearlyChartData($data)
    {
        $labels = [];
        $revenues = [];
        
        foreach ($data as $item) {
            $labels[] = (string)$item->year;
            $revenues[] = (float)$item->total_revenue;
        }

        return [
            'labels' => $labels,
            'revenues' => $revenues,
        ];
    }

    private function getMonthName($month)
    {
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        
        return $months[$month] ?? '';
    }
}

