<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ManagerController extends Controller
{
    public function approvals(Request $request)
    {
        $status = $request->get('status', 'pending');

        $query = Approval::with(['requester', 'approver'])->latest();
        if (strtolower($status) !== 'all') {
            $query->whereRaw('LOWER(status) = ?', [strtolower($status)]);
        }

        $approvals = $query->paginate(15);
        $products = Product::all();
        $recentSales = SalesOrder::latest()->take(20)->get();

        return view('manager.approvals.index', compact('approvals', 'status', 'products', 'recentSales'));
    }

    public function storeApprovalRequest(Request $request)
    {
        $request->validate([
            'type'           => 'required|in:return,stock_adjustment',
            'reference_code' => 'required|string|max:100',
            'reason'         => 'required|string|max:500',
            'product_id'     => 'nullable|exists:products,product_id',
            'qty'            => 'nullable|integer|min:1',
        ]);

        $user = Auth::user();

        Approval::create([
            'type'           => $request->type,
            'reference_code' => $request->reference_code,
            'requester_id'   => Auth::id(),
            'requester_name' => $user->full_name ?? $user->name ?? 'Staf',
            'description'    => $request->reason,
            'reason'         => $request->reason,
            'payload'        => [
                'product_id' => $request->product_id,
                'qty'        => (int) ($request->qty ?? 1),
            ],
            'status'         => 'pending',
        ]);

        return back()->with('success', 'Pengajuan otorisasi berhasil dikirim dan menunggu persetujuan Manager.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Approved,Rejected,approved,rejected',
        ]);

        if (strtolower($request->status) === 'approved') {
            return $this->approve($id);
        }

        return $this->reject($id);
    }

    public function approve($id)
    {
        $approval = Approval::findOrFail($id);

        if (strtolower($approval->status) !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($approval) {
            $payload = $approval->payload ?? [];
            $cartItems = $payload['cart'] ?? $payload['items'] ?? [];

            // 1. Eksekusi transaksi POS dengan diskon khusus
            if ($approval->type === 'discount' && !empty($cartItems)) {
                do {
                    $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(random_int(1, 9999), 4, '0', STR_PAD_LEFT);
                } while (SalesOrder::where('invoice_number', $invoiceNumber)->exists());

                $salesOrder = SalesOrder::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id'        => $approval->requester_id,
                    'customer_id'    => $payload['customer_id'] ?? null,
                    'customer_name'  => $payload['customer_name'] ?? 'Umum',
                    'total_amount'   => 0,
                    'payment_method' => $payload['payment_method'] ?? 'Cash',
                    'sales_date'     => now(),
                ]);

                $grandTotal = 0;

                foreach ($cartItems as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                    $unitPrice = (float) ($item['sell_price'] ?? $item['price'] ?? $product->sell_price);
                    $qty = (int) ($item['qty'] ?? 1);

                    if ($product->has_sn) {
                        $serialIds = array_values(array_unique(array_filter($item['serial_ids'] ?? [])));
                        foreach ($serialIds as $serialId) {
                            $serial = ProductSerial::where('serial_id', $serialId)
                                ->where('product_id', $product->product_id)
                                ->where('status', 'Available')
                                ->lockForUpdate()
                                ->firstOrFail();

                            SalesOrderItem::create([
                                'sales_id'   => $salesOrder->sales_id,
                                'product_id' => $product->product_id,
                                'serial_id'  => $serial->serial_id,
                                'qty'        => 1,
                                'sell_price' => $unitPrice,
                            ]);

                            $serial->update(['status' => 'Sold']);
                            $grandTotal += $unitPrice;
                        }
                    } else {
                        if ($product->stock < $qty) {
                            throw new \RuntimeException("Stok {$product->product_name} tidak mencukupi untuk disetujui.");
                        }

                        SalesOrderItem::create([
                            'sales_id'   => $salesOrder->sales_id,
                            'product_id' => $product->product_id,
                            'serial_id'  => null,
                            'qty'        => $qty,
                            'sell_price' => $unitPrice,
                        ]);

                        $product->decrement('stock', $qty);
                        $grandTotal += ($unitPrice * $qty);
                    }
                }

                $discount = (float) ($payload['discount'] ?? 0);
                $salesOrder->update([
                    'total_amount' => max(0, $grandTotal - $discount),
                ]);
            }

            // 2. Eksekusi penyesuaian stok rusak (pengurangan stok)
            if ($approval->type === 'stock_adjustment' && !empty($payload['product_id'])) {
                $product = Product::lockForUpdate()->find($payload['product_id']);
                if ($product) {
                    $product->decrement('stock', min($product->stock, (int) ($payload['qty'] ?? 1)));
                }
            }

            // 3. Eksekusi retur nota (pengembalian stok ke gudang)
            if ($approval->type === 'return' && !empty($payload['product_id'])) {
                $product = Product::lockForUpdate()->find($payload['product_id']);
                if ($product) {
                    $product->increment('stock', (int) ($payload['qty'] ?? 1));
                }
            }

            $approval->update([
                'status'      => 'Approved',
                'approver_id' => Auth::id(),
                'approved_at' => now(),
            ]);
        });

        return back()->with('success', "Pengajuan {$approval->reference_code} berhasil disetujui dan nota penjualan telah diterbitkan!");
    }

    public function reject($id)
    {
        $approval = Approval::findOrFail($id);

        $approval->update([
            'status'      => 'Rejected',
            'approver_id' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', "Pengajuan {$approval->reference_code} telah ditolak.");
    }
}