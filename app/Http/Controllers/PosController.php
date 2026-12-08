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
        $customers = \App\Models\Customer::orderBy('name')->get();

        return view('sales.pos.index', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,customer_id',
            'customer_name' => 'nullable|string|max:100',
            'payment_method' => 'required|in:Cash,QRIS,Transfer,EDC',
            'cart' => 'required|array|min:1',
            'cart.*.product_id' => 'required|exists:products,product_id',
            'cart.*.qty' => 'required|integer|min:1',
            'cart.*.serial_ids' => 'nullable|array',
        ]);

        /** @var SalesOrder $invoice */
        $invoice = DB::transaction(function () use ($request) {
            do {
                $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(random_int(1, 9999), 4, '0', STR_PAD_LEFT);
            } while (SalesOrder::where('invoice_number', $invoiceNumber)->exists());

            $customerName = $request->customer_name ?: 'Umum';
            if ($request->filled('customer_id')) {
                $cust = \App\Models\Customer::find($request->customer_id);
                if ($cust) {
                    $customerName = $cust->name;
                }
            }

            $salesOrder = SalesOrder::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => Auth::id(),
                'customer_id' => $request->customer_id,
                'customer_name' => $customerName,
                'total_amount' => 0,
                'payment_method' => $request->payment_method,
                'sales_date' => now(),
            ]);

            $grandTotal = 0;

            foreach ($request->cart as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                $unitPrice = (float) $product->sell_price;

                if ($product->has_sn) {
                    $serialIds = array_values(array_unique(array_filter($item['serial_ids'] ?? [])));
                    if (count($serialIds) !== (int) $item['qty']) {
                        throw new \RuntimeException("Produk {$product->product_name} wajib memilih {$item['qty']} Serial Number unik.");
                    }

                    foreach ($serialIds as $serialId) {
                        $serial = ProductSerial::where('serial_id', $serialId)
                            ->where('product_id', $product->product_id)
                            ->where('status', 'Available')
                            ->lockForUpdate()
                            ->firstOrFail();

                        SalesOrderItem::create([
                            'sales_id' => $salesOrder->sales_id,
                            'product_id' => $product->product_id,
                            'serial_id' => $serial->serial_id,
                            'qty' => 1,
                            'sell_price' => $unitPrice,
                        ]);

                        $serial->update(['status' => 'Sold']);
                        $grandTotal += $unitPrice;
                    }
                } else {
                    if ($product->stock < $item['qty']) {
                        throw new \RuntimeException("Stok {$product->product_name} tidak mencukupi (Sisa: {$product->stock}).");
                    }

                    SalesOrderItem::create([
                        'sales_id' => $salesOrder->sales_id,
                        'product_id' => $product->product_id,
                        'serial_id' => null,
                        'qty' => $item['qty'],
                        'sell_price' => $unitPrice,
                    ]);

                    $product->decrement('stock', $item['qty']);
                    $grandTotal += ($unitPrice * $item['qty']);
                }
            }

            $salesOrder->update(['total_amount' => $grandTotal]);

            return $salesOrder;
        });

        return redirect()->route('pos.invoice', $invoice->sales_id)->with('success', 'Transaksi Penjualan Berhasil!');
    }

    public function invoice(int|string $id)
    {
        $order = SalesOrder::with(['user', 'customer', 'items.product', 'items.serial'])->findOrFail($id);

        return view('sales.pos.invoice', compact('order'));
    }
}
