<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Laporan riwayat order & total pendapatan berdasarkan rentang tanggal.
     */
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Default: dari tanggal 1 bulan ini sampai hari ini
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $orders = Order::with('service')
            ->whereBetween('order_date', [$startDate, $endDate])
            ->orderBy('order_date')
            ->orderBy('id')
            ->get();

        // Ringkasan laporan (dihitung dari koleksi yang sudah diambil di atas)
        $totalIncome = $orders->sum('total_price');
        $totalWeight = $orders->sum('weight_kg');
        $totalOrders = $orders->count();

        return view('reports.index', compact(
            'orders', 'startDate', 'endDate', 'totalIncome', 'totalWeight', 'totalOrders'
        ));
    }
}
