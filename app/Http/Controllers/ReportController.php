<?php

namespace App\Http\Controllers;

use App\Models\OperationalExpense;
use App\Models\PurchaseOrder;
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

        // 2. Pendapatan Jasa & Part Servis (hanya yang status Selesai agar akurat secara akuntansi)
        $serviceTotal = ServiceOrder::where('status', 'Selesai')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('total_fee');

        $totalIncome = $salesTotal + $serviceTotal;

        // 3. HPP Barang Terjual (POS)
        $hppSales = SalesOrderItem::whereHas('salesOrder', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('sales_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        })->join('products', 'sales_order_items.product_id', '=', 'products.product_id')
          ->sum(DB::raw('sales_order_items.qty * products.buy_price'));

        // 4. HPP Sparepart Terpakai (Servis Selesai)
        $hppServiceParts = ServicePartUsed::whereHas('serviceOrder', function ($q) use ($startDate, $endDate) {
            $q->where('status', 'Selesai')
              ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        })->join('products', 'service_parts_used.product_id', '=', 'products.product_id')
          ->sum(DB::raw('service_parts_used.qty * products.buy_price'));

        $totalHpp = $hppSales + $hppServiceParts;
        $grossProfit = $totalIncome - $totalHpp;

        // 5. Beban Operasional (OPEX) & Laba Bersih (Net Profit)
        $totalOpex = OperationalExpense::whereBetween('expense_date', [$startDate, $endDate])
            ->sum('amount');
        $netProfit = $grossProfit - $totalOpex;

        // 6. Total Utang Supplier Berjalan (Accounts Payable)
        $accountsPayable = PurchaseOrder::whereIn('status', ['Ordered', 'Received'])
            ->whereIn('payment_status', ['Unpaid', 'Partial'])
            ->sum(DB::raw('total_amount - paid_amount'));

        // Breakdown Metode Pembayaran Kasir
        $paymentBreakdown = SalesOrder::whereBetween('sales_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select('payment_method', DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('payment_method')
            ->get();

        // Breakdown Pengeluaran Operasional per Kategori
        $expenseBreakdown = OperationalExpense::whereBetween('expense_date', [$startDate, $endDate])
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->get();

        return view('manager.reports.index', compact(
            'startDate', 'endDate', 'salesTotal', 'serviceTotal',
            'totalIncome', 'totalHpp', 'grossProfit', 'totalOpex',
            'netProfit', 'accountsPayable', 'paymentBreakdown', 'expenseBreakdown'
        ));
    }
}