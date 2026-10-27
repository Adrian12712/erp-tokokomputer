<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\ServiceOrder;
use App\Models\SalesOrderItem;
use App\Models\ServicePartUsed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-t'));

        // 1. Pendapatan Penjualan POS
        $salesTotal = SalesOrder::whereBetween('sales_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('total_amount');

        // 2. Pendapatan Jasa & Part Servis
        $serviceTotal = ServiceOrder::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('total_fee');

        $totalIncome = $salesTotal + $serviceTotal;

        // 3. Estimasi HPP Barang Terjual (POS)
        $hppSales = SalesOrderItem::whereHas('salesOrder', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('sales_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        })->join('products', 'sales_order_items.product_id', '=', 'products.product_id')
          ->sum(DB::raw('sales_order_items.qty * products.buy_price'));

        // 4. Estimasi HPP Sparepart Terpakai (Servis)
        $hppServiceParts = ServicePartUsed::whereHas('serviceOrder', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        })->join('products', 'service_parts_used.product_id', '=', 'products.product_id')
          ->sum(DB::raw('service_parts_used.qty * products.buy_price'));

        $totalHpp = $hppSales + $hppServiceParts;
        $grossProfit = $totalIncome - $totalHpp;

        // Breakdown Metode Pembayaran Kasir
        $paymentBreakdown = SalesOrder::whereBetween('sales_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select('payment_method', DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('payment_method')
            ->get();

        return view('manager.reports.index', compact(
            'startDate', 'endDate', 'salesTotal', 'serviceTotal', 
            'totalIncome', 'totalHpp', 'grossProfit', 'paymentBreakdown'
        ));
    }
}