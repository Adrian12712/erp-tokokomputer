<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'serials' => function ($q) {
            $q->where('status', 'Available');
        }])->get();

        return view('sales.pos.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'payment_method' => 'required|in:Cash,QRIS,Transfer,EDC',
            'cart' => 'required|array|min:1',
            'cart.*.product_id' => 'required|exists:products,product_id',
            'cart.*.qty' => 'required|integer|min:1',
            'cart.*.sell_price' => 'required|numeric|min:0',
            'cart.*.serial_ids' => 'nullable|array',
        ]);

        $invoice = null;

        DB::transaction(function () use ($request, &$invoice) {
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            $totalAmount = 0;
            foreach ($request->cart as $item) {
                $totalAmount += $item['sell_price'] * $item['qty'];
            }

            $salesOrder = SalesOrder::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'sales_date' => now(),
            ]);

            foreach ($request->cart as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->has_sn && !empty($item['serial_ids'])) {
                    foreach ($item['serial_ids'] as $serialId) {
                        if ($serialId) {
                            SalesOrderItem::create([
                                'sales_id' => $salesOrder->sales_id,
                                'product_id' => $item['product_id'],
                                'serial_id' => $serialId,
                                'qty' => 1,
                                'sell_price' => $item['sell_price'],
                            ]);

                            ProductSerial::where('serial_id', $serialId)->update(['status' => 'Sold']);
                        }
                    }
                } else {
                    SalesOrderItem::create([
                        'sales_id' => $salesOrder->sales_id,
                        'product_id' => $item['product_id'],
                        'serial_id' => null,
                        'qty' => $item['qty'],
                        'sell_price' => $item['sell_price'],
                    ]);
                }
            }

            $invoice = $salesOrder;
        });

        return redirect()->route('pos.invoice', $invoice->sales_id)->with('success', 'Transaksi Penjualan Berhasil!');
    }

    public function invoice($id)
    {
        $order = SalesOrder::with(['user', 'items.product', 'items.serial'])->findOrFail($id);
        return view('sales.pos.invoice', compact('order'));
    }
}