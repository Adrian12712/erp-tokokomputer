<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\OperationalExpense;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\ServiceOrder;
use App\Models\ServicePartUsed;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================================
        // A. METRIK OPERASIONAL HARIAN (TPS / MIS)
        // ==========================================
        $todayOmset = SalesOrder::whereDate('sales_date', today())->sum('total_amount');
        $todaySalesCount = SalesOrder::whereDate('sales_date', today())->count();
        $activeServicesCount = ServiceOrder::whereIn('status', ['Pemeriksaan', 'Menunggu_Part', 'Proses_Perbaikan'])->count();

        $criticalProducts = Product::withCount(['serials' => function ($q) {
            $q->where('status', 'Available');
        }])->get()->filter(function ($p) {
            $available = $p->has_sn ? $p->serials_count : (int) $p->stock;
            return $available <= $p->min_stock;
        });
        $criticalStockCount = $criticalProducts->count();

        $recentServices = ServiceOrder::with('customer')->latest()->take(5)->get();

        // ==========================================
        // B. METRIK EKSEKUTIF & BI BULAN BERJALAN (EIS)
        // ==========================================
        $monthStart = now()->startOfMonth()->toDateTimeString();
        $monthEnd = now()->endOfMonth()->toDateTimeString();

        // 1. Pendapatan & Pertumbuhan Bulanan (MoM Growth)
        $monthlySales = SalesOrder::whereBetween('sales_date', [$monthStart, $monthEnd])->sum('total_amount');
        $monthlyService = ServiceOrder::where('status', 'Selesai')
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('total_fee');
        $monthlyRevenue = $monthlySales + $monthlyService;

        $lastMonthStart = now()->subMonthNoOverflow()->startOfMonth()->toDateTimeString();
        $lastMonthEnd = now()->subMonthNoOverflow()->endOfMonth()->toDateTimeString();
        $lastMonthRevenue = SalesOrder::whereBetween('sales_date', [$lastMonthStart, $lastMonthEnd])->sum('total_amount')
            + ServiceOrder::where('status', 'Selesai')->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->sum('total_fee');

        $revenueGrowthPct = $lastMonthRevenue > 0
            ? round((($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : 100;

        // 2. Estimasi Laba Bersih Bulan Ini (Net Profit)
        $hppSales = SalesOrderItem::whereHas('salesOrder', fn ($q) => $q->whereBetween('sales_date', [$monthStart, $monthEnd]))
            ->join('products', 'sales_order_items.product_id', '=', 'products.product_id')
            ->sum(DB::raw('sales_order_items.qty * products.buy_price'));

        $hppParts = ServicePartUsed::whereHas('serviceOrder', fn ($q) => $q->where('status', 'Selesai')->whereBetween('created_at', [$monthStart, $monthEnd]))
            ->join('products', 'service_parts_used.product_id', '=', 'products.product_id')
            ->sum(DB::raw('service_parts_used.qty * products.buy_price'));

        $monthlyOpex = OperationalExpense::whereBetween('expense_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');

        $monthlyNetProfit = $monthlyRevenue - ($hppSales + $hppParts) - $monthlyOpex;

        // 3. Top 5 Produk Terlaris (Fast-Moving BI Analytics)
        $topProducts = SalesOrderItem::select(
                'products.product_name',
                'products.product_code',
                DB::raw('SUM(sales_order_items.qty) as total_qty'),
                DB::raw('SUM(sales_order_items.qty * sales_order_items.sell_price) as total_revenue')
            )
            ->join('products', 'sales_order_items.product_id', '=', 'products.product_id')
            ->whereHas('salesOrder', fn ($q) => $q->whereBetween('sales_date', [$monthStart, $monthEnd]))
            ->groupBy('products.product_id', 'products.product_name', 'products.product_code')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // 4. Top 5 Pelanggan Bernilai Tinggi (CRM Pareto Insight)
        $topCustomers = Customer::withSum('salesOrders', 'total_amount')
            ->withSum(['serviceOrders' => fn ($q) => $q->where('status', 'Selesai')], 'total_fee')
            ->get()
            ->map(function ($c) {
                $c->lifetime_value = ($c->sales_orders_sum_total_amount ?? 0) + ($c->service_orders_sum_total_fee ?? 0);
                return $c;
            })
            ->sortByDesc('lifetime_value')
            ->take(5);

        // 5. Posisi Utang Supplier (Accounts Payable Alert)
        $totalAccountsPayable = PurchaseOrder::whereIn('status', ['Ordered', 'Received'])
            ->whereIn('payment_status', ['Unpaid', 'Partial'])
            ->sum(DB::raw('total_amount - paid_amount'));

        return view('dashboard', compact(
            'todayOmset', 'todaySalesCount', 'activeServicesCount',
            'criticalStockCount', 'criticalProducts', 'recentServices',
            'monthlyRevenue', 'revenueGrowthPct', 'monthlyNetProfit',
            'topProducts', 'topCustomers', 'totalAccountsPayable'
        ));
    }

    // Endpoint API JSON Realtime untuk Grafik Tren Penjualan vs Servis (7 Hari Terakhir)
    public function chartApi()
    {
        $dates = collect();
        $salesTotals = collect();
        $serviceTotals = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dateLabel = now()->subDays($i)->format('d M');

            $sales = SalesOrder::whereDate('sales_date', $date)->sum('total_amount');
            $service = ServiceOrder::where('status', 'Selesai')->whereDate('created_at', $date)->sum('total_fee');

            $dates->push($dateLabel);
            $salesTotals->push((float) $sales);
            $serviceTotals->push((float) $service);
        }

        return response()->json([
            'labels' => $dates,
            'data' => $salesTotals, // Tetap dipertahankan untuk kompatibilitas chart lama
            'service_data' => $serviceTotals,
            'today_omset' => 'Rp ' . number_format(SalesOrder::whereDate('sales_date', today())->sum('total_amount'), 0, ',', '.'),
            'today_sales_count' => SalesOrder::whereDate('sales_date', today())->count(),
        ]);
    }
}