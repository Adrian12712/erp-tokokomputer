<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use App\Models\ServicePartUsed;
use App\Models\Product;
use App\Models\ProductSerial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index()
    {
        $services = ServiceOrder::with(['user', 'partsUsed'])->latest()->get();
        return view('service.index', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:30',
            'unit_description' => 'required|string|max:150',
            'complaint' => 'required|string',
            'labor_fee' => 'nullable|numeric|min:0',
        ]);

        $sttpNumber = 'STTP-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

        $service = ServiceOrder::create([
            'sttp_number' => $sttpNumber,
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'unit_description' => $request->unit_description,
            'complaint' => $request->complaint,
            'status' => 'Pemeriksaan',
            'labor_fee' => $request->labor_fee ?? 0,
            'total_fee' => $request->labor_fee ?? 0,
        ]);

        return redirect()->route('service.show', $service->service_id)->with('success', 'Tanda Terima Servis (STTP) Berhasil Diterbitkan!');
    }

    public function show($id)
    {
        $service = ServiceOrder::with(['user', 'partsUsed.product', 'partsUsed.serial'])->findOrFail($id);
        $products = Product::with(['serials' => function ($q) {
            $q->where('status', 'Available');
        }])->get();

        return view('service.show', compact('service', 'products'));
    }

    public function updateStatus(Request $request, $id)
    {
        $service = ServiceOrder::findOrFail($id);
        $request->validate([
            'status' => 'required|in:Pemeriksaan,Menunggu_Part,Proses_Perbaikan,Selesai,Batal',
            'labor_fee' => 'required|numeric|min:0',
        ]);

        $partsTotal = $service->partsUsed->sum(function ($p) {
            return $p->price * $p->qty;
        });

        $service->update([
            'status' => $request->status,
            'labor_fee' => $request->labor_fee,
            'total_fee' => $request->labor_fee + $partsTotal,
        ]);

        return back()->with('success', 'Status pengerjaan & biaya jasa berhasil diperbarui!');
    }

    public function addPart(Request $request, $id)
    {
        $service = ServiceOrder::findOrFail($id);
        $request->validate([
            'product_id' => 'required|exists:products,product_id',
            'qty' => 'required|integer|min:1',
            'serial_id' => 'nullable|exists:product_serials,serial_id',
        ]);

        DB::transaction(function () use ($request, $service) {
            $product = Product::findOrFail($request->product_id);

            ServicePartUsed::create([
                'service_id' => $service->service_id,
                'product_id' => $product->product_id,
                'serial_id' => $request->serial_id,
                'qty' => $request->qty,
                'price' => $product->sell_price,
            ]);

            if ($request->serial_id) {
                ProductSerial::where('serial_id', $request->serial_id)->update(['status' => 'In_Service']);
            }

            $service->refresh();
            $partsTotal = $service->partsUsed->sum(function ($p) {
                return $p->price * $p->qty;
            });
            $service->update(['total_fee' => $service->labor_fee + $partsTotal]);
        });

        return back()->with('success', 'Sparepart berhasil ditambahkan ke unit servis!');
    }

    public function printSttp($id)
    {
        $service = ServiceOrder::with('user')->findOrFail($id);
        return view('service.print_sttp', compact('service'));
    }

    public function invoice($id)
    {
        $service = ServiceOrder::with(['user', 'partsUsed.product', 'partsUsed.serial'])->findOrFail($id);
        return view('service.invoice', compact('service'));
    }
}