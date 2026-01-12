<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // Panggil Model Order yang sudah kamu punya
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil ID user yang sedang login
        $userId = Auth::id() ?? 1; 

        // 2. Mulai query dasar
        $query = Order::where('user_id', $userId)->with('items');

        // 3. Filter berdasarkan tahun (year)
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->input('year'));
        }

        // 4. Filter berdasarkan bulan (month)
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->input('month'));
        }

        // 5. Filter berdasarkan status
        if ($request->filled('filter_status')) {
            $status = $request->input('filter_status');
            
            // Status pembayaran
            if ($status === 'paid') {
                $query->where('status', 'paid');
            } elseif ($status === 'pending') {
                $query->where('status', 'pending');
            } elseif ($status === 'cancelled') {
                $query->where('status', 'cancelled');
            }
            // Status pengiriman
            elseif ($status === 'delivery_pending') {
                $query->where('delivery_status', 'pending');
            } elseif ($status === 'delivery_selesai') {
                $query->where('delivery_status', 'selesai');
            } elseif ($status === 'delivery_returned') {
                $query->where('delivery_status', 'returned');
            }
        }

        // 6. Urutkan dari yang terbaru
        $orders = $query->orderBy('created_at', 'desc')->get();

        // 7. Ambil daftar tahun yang tersedia untuk dropdown
        $availableYears = Order::where('user_id', $userId)
                                ->selectRaw('YEAR(created_at) as year')
                                ->distinct()
                                ->orderBy('year', 'desc')
                                ->pluck('year');

        // 8. Kirim data ke tampilan
        return view('orders.history', compact('orders', 'availableYears'));
    }
}