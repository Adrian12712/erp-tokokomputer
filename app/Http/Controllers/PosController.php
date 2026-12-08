<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\Customer;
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
        $customers = Customer::orderBy('name')->get();

        return view('sales.pos.index', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'        => 'nullable|exists:customers,customer_id',
            'customer_name'      => 'nullable|string|max:100',
            'payment_method'     => 'required|in:Cash,QRIS,Transfer,EDC',
            'discount'           => 'nullable|numeric|min:0',
            'cart'               => 'required|array|min:1',
            'cart.*.product_id'  => 'required|exists:products,product_id',
            'cart.*.qty'         => 'required|integer|min:1',
            'cart.*.serial_ids'  => 'nullable|array',
        ]);

        // Hitung subtotal asli berdasarkan harga database agar tidak bisa dimanipulasi dari browser
        $subtotal = 0;
        $normalizedCart = [];

        foreach ($request->cart as $item) {
            $product = Product::findOrFail($item['product_id']);
            $qty = (int) $item['qty'];
            $unitPrice = (float) $product->sell_price;
            $subtotal += ($unitPrice * $qty);

            $normalizedCart[] = [
                'product_id' => $product->product_id,
                'qty'        => $qty,
                'sell_price' => $unitPrice,
                'serial_ids' => $item['serial_ids'] ?? [],
            ];
        }

        $discount = (float) ($request->discount ?? 0);
        if ($discount > $subtotal) {
            return back()->withErrors(['discount' => 'Nominal diskon tidak boleh melebihi subtotal belanja.']);
        }

        $discountPercent = $subtotal > 0 ? ($discount / $subtotal) * 100 : 0;

        // Cek role user lewat relasi role (sesuaikan jika kolom di tabel roles bernama role_code / code / name)
        $user = Auth::user();
        $userRole = strtoupper(
            optional($user->role)->role_code
            ?? optional($user->role)->code
            ?? optional($user->role)->role_name
            ?? optional($user->role)->name
            ?? ''
        );

        // Jika diskon > 10% dan bukan MANAGER/ADMIN, tahan transaksi dan kirim ke Otorisasi Manager
        if ($discountPercent > 10 && !in_array($userRole, ['MANAGER', 'ADMIN'])) {
            $refCode = 'REQ-POS-' . now()->format('YmdHis');

            $customerName = $request->customer_name ?: 'Umum';
            if ($request->filled('customer_id')) {
                $cust = Customer::find($request->customer_id);
                if ($cust) {
                    $customerName = $cust->name;
                }
            }

            $reasonText = 'Pengajuan diskon khusus Rp ' . number_format($discount, 0, ',', '.') . ' (' . round($discountPercent, 1) . '%)';
            
            Approval::create([
                'type'           => 'discount',
                'reference_code' => $refCode,
                'requester_id'   => Auth::id(),
                'requester_name' => $user->full_name ?? $user->name ?? 'Kasir',
                'description'    => $reasonText,
                'reason'         => $reasonText,
                'payload'        => [
                    'customer_id'    => $request->customer_id,
                    'customer_name'  => $customerName,
                    'payment_method' => $request->payment_method,
                    'subtotal'       => $subtotal,
                    'discount'       => $discount,
                    'cart'           => $normalizedCart,
                ],
                'status'         => 'pending',
            ]);

            return redirect()->route('pos.index')
                ->with('warning', "Diskon melebihi 10% (" . round($discountPercent, 1) . "%). Transaksi {$refCode} dikirim ke Otorisasi Manager untuk disetujui.");
        }

        /** @var SalesOrder $invoice */
        $invoice = DB::transaction(function () use ($request, $normalizedCart, $discount) {
            do {
                $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(random_int(1, 9999), 4, '0', STR_PAD_LEFT);
            } while (SalesOrder::where('invoice_number', $invoiceNumber)->exists());

            $customerName = $request->customer_name ?: 'Umum';
            if ($request->filled('customer_id')) {
                $cust = Customer::find($request->customer_id);
                if ($cust) {
                    $customerName = $cust->name;
                }
            }

            $salesOrder = SalesOrder::create([
                'invoice_number' => $invoiceNumber,
                'user_id'        => Auth::id(),
                'customer_id'    => $request->customer_id,
                'customer_name'  => $customerName,
                'total_amount'   => 0,
                'payment_method' => $request->payment_method,
                'sales_date'     => now(),
            ]);

            $grandTotal = 0;

            foreach ($normalizedCart as $item) {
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
                    if ($product->stock < $item['qty']) {
                        throw new \RuntimeException("Stok {$product->product_name} tidak mencukupi (Sisa: {$product->stock}).");
                    }

                    SalesOrderItem::create([
                        'sales_id'   => $salesOrder->sales_id,
                        'product_id' => $product->product_id,
                        'serial_id'  => null,
                        'qty'        => $item['qty'],
                        'sell_price' => $unitPrice,
                    ]);

                    $product->decrement('stock', $item['qty']);
                    $grandTotal += ($unitPrice * $item['qty']);
                }
            }

            $finalTotal = max(0, $grandTotal - $discount);
            $salesOrder->update(['total_amount' => $finalTotal]);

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