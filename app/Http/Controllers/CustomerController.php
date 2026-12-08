<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount(['salesOrders', 'serviceOrders'])
            ->withSum('salesOrders', 'total_amount')
            ->withSum('serviceOrders', 'total_fee');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('customer_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('segment')) {
            $query->where('segment', $request->segment);
        }

        $customers = $query->latest()->paginate(15);
        return view('crm.customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'segment' => 'required|in:Retail,Corporate,Instansi/Sekolah',
            'notes' => 'nullable|string',
        ]);

        $lastId = Customer::max('customer_id') ?? 0;
        $code = 'CUST-' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);

        Customer::create([
            'customer_code' => $code,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'segment' => $request->segment,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Data pelanggan berhasil ditambahkan!');
    }

    public function show($id)
    {
        $customer = Customer::with([
            'salesOrders.items.product',
            'salesOrders.items.serial',
            'serviceOrders.partsUsed.product'
        ])->findOrFail($id);

        return view('crm.customers.show', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'segment' => 'required|in:Retail,Corporate,Instansi/Sekolah',
            'notes' => 'nullable|string',
        ]);

        $customer->update($request->only(['name', 'phone', 'email', 'address', 'segment', 'notes']));
        return back()->with('success', 'Profil pelanggan berhasil diperbarui!');
    }
}