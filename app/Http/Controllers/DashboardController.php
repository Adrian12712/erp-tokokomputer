<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\ServiceOrder;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Omset Harian (Hari Ini)
        $todayOmset = SalesOrder::whereDate('sales_date', today())->sum('total_amount');

        // 2. Jumlah Transaksi POS Hari Ini
        $todaySalesCount = SalesOrder::whereDate('sales_date', today())->count();

        // 3. Jumlah Unit Servis Aktif (Masih Pengerjaan/Pemeriksaan)
        $activeServicesCount = ServiceOrder::whereIn('status', ['Pemeriksaan', 'Menunggu_Part', 'Proses_Perbaikan'])->count();

        // 4. Jumlah Produk Stok Kritis (Stok Available <= Min Stock)
        $criticalStockCount = Product::withCount(['serials' => function ($q) {
            $q->where('status', 'Available');
        }])->get()->filter(function ($p) {
            return $p->serials_count <= $p->min_stock;
        })->count();

        // 5. Antrean Servis Terkini (5 Unit Terbaru)
        $recentServices = ServiceOrder::latest()->take(5)->get();

        return view('dashboard', compact(
            'todayOmset', 'todaySalesCount', 'activeServicesCount', 
            'criticalStockCount', 'recentServices'
        ));
    }

    // Endpoint API JSON Realtime untuk Grafik Tren Penjualan (7 Hari Terakhir)
    public function chartApi()
    {
        $dates = collect();
        $totals = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dateLabel = now()->subDays($i)->format('d M');

            $total = SalesOrder::whereDate('sales_date', $date)->sum('total_amount');

            $dates->push($dateLabel);
            $totals->push((float) $total);
        }

        return response()->json([
            'labels' => $dates,
            'data' => $totals,
            'today_omset' => 'Rp ' . number_format(SalesOrder::whereDate('sales_date', today())->sum('total_amount'), 0, ',', '.'),
            'today_sales_count' => SalesOrder::whereDate('sales_date', today())->count(),
        ]);
    }
}