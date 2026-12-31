<?php

namespace App\Http\Controllers;

use App\Models\Order;

class DashboardController extends Controller
{
    /**
     * Halaman dashboard berisi ringkasan hari ini.
     */
    public function index()
    {
        $today = now()->toDateString();

        // Card 1: jumlah order yang masuk hari ini
        $todayOrders = Order::whereDate('order_date', $today)->count();

        // Card 2: cucian yang belum selesai (status Diterima atau Proses)
        $inProcess = Order::whereIn('status', ['Diterima', 'Proses'])->count();

        // Card 3: total pendapatan dari order yang masuk hari ini
        $todayIncome = Order::whereDate('order_date', $today)->sum('total_price');

        // Tabel antrean yang masih aktif (belum diambil), yang paling lama di atas
        $activeOrders = Order::with('service')
            ->where('status', '!=', 'Diambil')
            ->orderBy('order_date')
            ->orderBy('id')
            ->take(8)
            ->get();

        return view('dashboard', compact('todayOrders', 'inProcess', 'todayIncome', 'activeOrders'));
    }
}
