<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\ProductSerial;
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
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,product_id',
            'products.*.qty_ordered' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $poNumber = 'PO-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

            $po = PurchaseOrder::create([
                'po_number' => $poNumber,
                'supplier_id' => $request->supplier_id,
                'user_id' => Auth::id(),
                'status' => 'Ordered',
                'po_date' => $request->po_date,
            ]);

            foreach ($request->products as $item) {
                PurchaseOrderItem::create([
                    'po_id' => $po->po_id,
                    'product_id' => $item['product_id'],
                    'qty_ordered' => $item['qty_ordered'],
                    'qty_received' => 0,
                ]);
            }
        });

        return back()->with('success', 'Purchase Order (PO) berhasil dibuat!');
    }

    public function show($id)
    {
        $po = PurchaseOrder::with(['supplier', 'user', 'items.product'])->findOrFail($id);
        return view('procurement.orders.show', compact('po'));
    }

    public function receive(Request $request, $id)
    {
        $po = PurchaseOrder::with('items.product')->findOrFail($id);

        $request->validate([
            'items' => 'required|array',
            'items.*.po_item_id' => 'required|exists:purchase_order_items,po_item_id',
            'items.*.qty_receive_now' => 'required|integer|min:0',
            'serials' => 'nullable|array', // Format: serials[product_id][] = "SN123"
        ]);

        DB::transaction(function () use ($request, $po) {
            $allFullyReceived = true;

            foreach ($request->items as $itemData) {
                $item = PurchaseOrderItem::findOrFail($itemData['po_item_id']);
                $qtyNow = (int)$itemData['qty_receive_now'];

                if ($qtyNow > 0) {
                    $item->qty_received += $qtyNow;
                    $item->save();

                    // Jika produk memiliki Serial Number (has_sn = true)
                    if ($item->product->has_sn && isset($request->serials[$item->product_id])) {
                        $inputSerials = array_filter($request->serials[$item->product_id]);
                        foreach ($inputSerials as $sn) {
                            if (!empty(trim($sn))) {
                                ProductSerial::firstOrCreate([
                                    'product_id' => $item->product_id,
                                    'serial_number' => trim($sn),
                                ], [
                                    'status' => 'Available',
                                ]);
                            }
                        }
                    }
                }

                if ($item->qty_received < $item->qty_ordered) {
                    $allFullyReceived = false;
                }
            }

            if ($allFullyReceived) {
                $po->update(['status' => 'Received']);
            }
        });

        return redirect()->route('po.show', $po->po_id)->with('success', 'Penerimaan barang & Serial Number berhasil diproses!');
    }
}