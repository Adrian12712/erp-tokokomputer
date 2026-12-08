<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\ServiceOrder;
use App\Models\ServicePartUsed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index()
    {
        $services = ServiceOrder::with(['user', 'customer', 'partsUsed'])->latest()->get();
        $customers = Customer::orderBy('name')->get();

        return view('service.index', compact('services', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,customer_id',
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:30',
            'unit_description' => 'required|string|max:150',
            'complaint' => 'required|string',
            'labor_fee' => 'nullable|numeric|min:0',
        ]);

        $customer = null;
        if ($request->filled('customer_id')) {
            $customer = Customer::find($request->customer_id);
        } else {
            $customer = Customer::firstOrCreate(
                ['phone' => $request->customer_phone],
                [
                    'customer_code' => 'CUST-' . str_pad((Customer::max('customer_id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
                    'name' => $request->customer_name,
                    'segment' => 'Retail',
                ]
            );
        }

        do {
            $sttpNumber = 'STTP-' . date('Ymd') . '-' . str_pad(random_int(1, 999), 3, '0', STR_PAD_LEFT);
        } while (ServiceOrder::where('sttp_number', $sttpNumber)->exists());

        $service = ServiceOrder::create([
            'sttp_number' => $sttpNumber,
            'user_id' => Auth::id(),
            'customer_id' => $customer?->customer_id,
            'customer_name' => $customer ? $customer->name : $request->customer_name,
            'customer_phone' => $customer ? $customer->phone : $request->customer_phone,
            'unit_description' => $request->unit_description,
            'complaint' => $request->complaint,
            'status' => 'Pemeriksaan',
            'labor_fee' => $request->labor_fee ?? 0,
            'total_fee' => $request->labor_fee ?? 0,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_SERVICE',
            'description' => "Menerbitkan STTP {$sttpNumber} untuk unit {$service->unit_description}",
        ]);

        return redirect()->route('service.show', $service->service_id)->with('success', 'Tanda Terima Servis (STTP) Berhasil Diterbitkan!');
    }

    public function show(int|string $id)
    {
        $service = ServiceOrder::with(['user', 'customer', 'partsUsed.product', 'partsUsed.serial'])->findOrFail($id);
        $products = Product::with(['serials' => function ($q) {
            $q->where('status', 'Available');
        }])->get();

        return view('service.show', compact('service', 'products'));
    }

    public function updateStatus(Request $request, int|string $id)
    {
        $service = ServiceOrder::with('partsUsed.product')->findOrFail($id);
        $request->validate([
            'status' => 'required|in:Pemeriksaan,Menunggu_Part,Proses_Perbaikan,Selesai,Batal',
            'labor_fee' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $service) {
            $oldStatus = $service->status;
            $newStatus = $request->status;

            // Jika servis dibatalkan dari status aktif, kembalikan seluruh sparepart ke stok gudang
            if ($newStatus === 'Batal' && $oldStatus !== 'Batal') {
                foreach ($service->partsUsed as $part) {
                    if ($part->serial_id) {
                        ProductSerial::where('serial_id', $part->serial_id)->update(['status' => 'Available']);
                    } elseif ($part->product) {
                        $part->product->increment('stock', $part->qty);
                    }
                }
            }

            $partsTotal = $newStatus === 'Batal'
                ? 0
                : $service->partsUsed->sum(fn ($p) => $p->price * $p->qty);

            $service->update([
                'status' => $newStatus,
                'labor_fee' => $newStatus === 'Batal' ? 0 : $request->labor_fee,
                'total_fee' => $newStatus === 'Batal' ? 0 : ($request->labor_fee + $partsTotal),
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'UPDATE_SERVICE_STATUS',
                'description' => "Mengubah status {$service->sttp_number} dari {$oldStatus} ke {$newStatus}",
            ]);
        });

        return back()->with('success', 'Status pengerjaan & biaya jasa berhasil diperbarui!');
    }

    public function addPart(Request $request, int|string $id)
    {
        $service = ServiceOrder::findOrFail($id);

        if (in_array($service->status, ['Selesai', 'Batal'])) {
            return back()->withErrors(['status' => "Tidak dapat menambah sparepart pada servis berstatus {$service->status}."]);
        }

        $request->validate([
            'product_id' => 'required|exists:products,product_id',
            'qty' => 'required|integer|min:1',
            'serial_id' => 'nullable|exists:product_serials,serial_id',
        ]);

        DB::transaction(function () use ($request, $service) {
            $product = Product::lockForUpdate()->findOrFail($request->product_id);

            if ($product->has_sn) {
                if ((int) $request->qty !== 1 || !$request->filled('serial_id')) {
                    throw new \RuntimeException("Produk ber-SN ({$product->product_name}) wajib diinput 1 unit per baris beserta Serial Number-nya.");
                }

                $serial = ProductSerial::where('serial_id', $request->serial_id)
                    ->where('product_id', $product->product_id)
                    ->where('status', 'Available')
                    ->lockForUpdate()
                    ->firstOrFail();

                ServicePartUsed::create([
                    'service_id' => $service->service_id,
                    'product_id' => $product->product_id,
                    'serial_id' => $serial->serial_id,
                    'qty' => 1,
                    'price' => $product->sell_price,
                ]);

                $serial->update(['status' => 'In_Service']);
            } else {
                if ($product->stock < $request->qty) {
                    throw new \RuntimeException("Stok {$product->product_name} tidak mencukupi (Sisa: {$product->stock}).");
                }

                ServicePartUsed::create([
                    'service_id' => $service->service_id,
                    'product_id' => $product->product_id,
                    'serial_id' => null,
                    'qty' => $request->qty,
                    'price' => $product->sell_price,
                ]);

                $product->decrement('stock', $request->qty);
            }

            $service->refresh();
            $partsTotal = $service->partsUsed->sum(fn ($p) => $p->price * $p->qty);
            $service->update(['total_fee' => $service->labor_fee + $partsTotal]);
        });

        return back()->with('success', 'Sparepart berhasil ditambahkan ke unit servis!');
    }

    public function printSttp(int|string $id)
    {
        $service = ServiceOrder::with(['user', 'customer'])->findOrFail($id);
        return view('service.print_sttp', compact('service'));
    }

    public function invoice(int|string $id)
    {
        $service = ServiceOrder::with(['user', 'customer', 'partsUsed.product', 'partsUsed.serial'])->findOrFail($id);
        return view('service.invoice', compact('service'));
    }
}