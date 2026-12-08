<?php

namespace App\Http\Controllers;

use App\Models\OperationalExpense;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-t'));

        $expenses = OperationalExpense::with('user')
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->latest('expense_date')
            ->get();

        // Daftar PO yang berstatus Received/Ordered namun belum lunas (Accounts Payable)
        $unpaidOrders = PurchaseOrder::with('supplier')
            ->whereIn('status', ['Ordered', 'Received'])
            ->whereIn('payment_status', ['Unpaid', 'Partial'])
            ->orderBy('due_date', 'asc')
            ->get();

        $totalExpense = $expenses->sum('amount');
        $totalPayable = $unpaidOrders->sum(fn ($po) => $po->total_amount - $po->paid_amount);

        return view('finance.index', compact(
            'expenses', 'unpaidOrders', 'startDate', 'endDate', 'totalExpense', 'totalPayable'
        ));
    }

    public function storeExpense(Request $request)
    {
        $request->validate([
            'category' => 'required|in:Listrik_Air_Internet,Sewa_Tempat,Gaji_Bonus,Operasional_Toko,Pemasaran,Lainnya',
            'description' => 'required|string|max:200',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:Cash,Transfer,QRIS',
            'expense_date' => 'required|date',
        ]);

        $code = 'EXP-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

        OperationalExpense::create([
            'expense_code' => $code,
            'user_id' => Auth::id(),
            'category' => $request->category,
            'description' => $request->description,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'expense_date' => $request->expense_date,
        ]);

        return back()->with('success', 'Pengeluaran operasional berhasil dicatat!');
    }

    public function payPurchaseOrder(Request $request, int|string $id)
    {
        $po = PurchaseOrder::findOrFail($id);
        $remaining = $po->total_amount - $po->paid_amount;

        $request->validate([
            'pay_amount' => 'required|numeric|min:1|max:' . $remaining,
        ]);

        $newPaid = $po->paid_amount + $request->pay_amount;
        $status = $newPaid >= $po->total_amount ? 'Paid' : 'Partial';

        $po->update([
            'paid_amount' => $newPaid,
            'payment_status' => $status,
        ]);

        return back()->with('success', "Pembayaran PO {$po->po_number} berhasil dicatat (Status: {$status})!");
    }
}