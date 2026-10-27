<?php

namespace App\Http\Controllers;

use App\Models\ProductSerial;
use Illuminate\Http\Request;

class WarrantyController extends Controller
{
    public function index(Request $request)
    {
        $searchSn = $request->query('sn');
        $serialData = null;

        if ($searchSn) {
            $serialData = ProductSerial::with(['product', 'salesOrderItem.salesOrder.user'])
                ->where('serial_number', trim($searchSn))
                ->first();
        }

        return view('sales.warranty.index', compact('serialData', 'searchSn'));
    }
}