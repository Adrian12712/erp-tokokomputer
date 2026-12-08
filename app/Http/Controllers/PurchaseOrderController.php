<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $orders = PurchaseOrder::with(['supplier', 'user', 'items'])->latest()->get();
        $suppliers = Supplier::all();
        $products = Product::all();

        return view('procurement.orders.index', compact('orders', 'suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,supplier_id',
            'po_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:po_date',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,product_id',
            'products.*.qty_ordered' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            do {
                $poNumber = 'PO-' . date('Ymd') . '-' . str_pad(random_int(1, 999), 3, '0', STR_PAD_LEFT);
            } while (PurchaseOrder::where('po_number', $poNumber)->exists());

            $po = PurchaseOrder::create([
                'po_number' => $poNumber,
                'supplier_id' => $request->supplier_id,
                'user_id' => Auth::id(),
                'status' => 'Ordered',
                'po_date' => $request->po_date,
                'total_amount' => 0,
                'paid_amount' => 0,
                'payment_status' => 'Unpaid',
                'due_date' => $request->due_date ?? now()->parse($request->po_date)->addDays(30)->toDateString(),
            ]);

            $totalAmount = 0;

            foreach ($request->products as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qtyOrdered = (int) $item['qty_ordered'];

                PurchaseOrderItem::create([
                    'po_id' => $po->po_id,
                    'product_id' => $product->product_id,
                    'qty_ordered' => $qtyOrdered,
                    'qty_received' => 0,
                ]);

                $totalAmount += ((float) $product->buy_price * $qtyOrdered);
            }

            $po->update(['total_amount' => $totalAmount]);
        });

        return back()->with('success', 'Purchase Order (PO) & tagihan utang supplier berhasil dibuat!');
    }

    public function show(int|string $id)
    {
        $po = PurchaseOrder::with(['supplier', 'user', 'items.product'])->findOrFail($id);

        return view('procurement.orders.show', compact('po'));
    }

    public function receive(Request $request, int|string $id)
    {
        $po = PurchaseOrder::with('items.product')->findOrFail($id);

        if (in_array($po->status, ['Received', 'Cancelled'])) {
            return back()->withErrors(['status' => "PO {$po->po_number} sudah berstatus {$po->status} dan tidak dapat diproses ulang."]);
        }

        $request->validate([
            'items' => 'required|array',
            'items.*.po_item_id' => 'required|exists:purchase_order_items,po_item_id',
            'items.*.qty_receive_now' => 'required|integer|min:0',
            'serials' => 'nullable|array',
        ]);

        DB::transaction(function () use ($request, $po) {
            $allFullyReceived = true;

            foreach ($request->items as $itemData) {
                $item = PurchaseOrderItem::where('po_id', $po->po_id)
                    ->where('po_item_id', $itemData['po_item_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $qtyNow = (int) $itemData['qty_receive_now'];
                $remainingQty = $item->qty_ordered - $item->qty_received;

                if ($qtyNow > $remainingQty) {
                    throw new \RuntimeException("Jumlah terima untuk {$item->product->product_name} melebihi sisa pesanan ({$remainingQty} unit).");
                }

                if ($qtyNow > 0) {
                    $product = Product::lockForUpdate()->findOrFail($item->product_id);

                    if ($product->has_sn) {
                        $rawSerials = $request->serials[$item->product_id] ?? [];
                        $cleanSerials = array_values(array_unique(array_filter(array_map('trim', $rawSerials))));

                        if (count($cleanSerials) !== $qtyNow) {
                            throw new \RuntimeException("Produk {$product->product_name} memerlukan tepat {$qtyNow} Serial Number unik.");
                        }

                        foreach ($cleanSerials as $sn) {
                            if (ProductSerial::where('serial_number', $sn)->exists()) {
                                throw new \RuntimeException("Serial Number '{$sn}' sudah terdaftar di sistem.");
                            }

                            ProductSerial::create([
                                'product_id' => $product->product_id,
                                'serial_number' => $sn,
                                'status' => 'Available',
                            ]);
                        }
                    } else {
                        $product->increment('stock', $qtyNow);
                    }

                    $item->qty_received += $qtyNow;
                    $item->save();
                }

                if ($item->qty_received < $item->qty_ordered) {
                    $allFullyReceived = false;
                }
            }

            if ($allFullyReceived) {
                $po->update(['status' => 'Received']);
            }
        });

        return redirect()->route('po.show', $po->po_id)->with('success', 'Penerimaan barang & update stok berhasil diproses!');
    }
}