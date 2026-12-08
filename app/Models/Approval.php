<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    
    protected $primaryKey = 'approval_id';
    protected $fillable = [
        'type',           // 'discount', 'return', 'stock_adjustment'
        'reference_code', // Kode POS / Produk
        'requester_id',
        'requester_name',
        'approver_id',
        'description',
        'reason',
        'payload',        // JSON detail perubahan (misal: nilai diskon, qty retur, product_id)
        'status',         // 'pending', 'approved', 'rejected'
        'approved_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'approved_at' => 'datetime',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}