<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'po_id',
        'vendor_id',
        'tgl_invoice',
        'total_bayar',
        'status',
    ];

    public function purchase_orders()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id');
    }

    public function vendors()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}