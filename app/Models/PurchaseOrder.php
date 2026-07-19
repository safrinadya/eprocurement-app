<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'penawaran_id',
        'tgl_po',
        'total_harga',
        'status',
    ];

    public function penawaran_hargas()
    {
        return $this->belongsTo(PenawaranHarga::class, 'penawaran_id');
    }

    public function invoices()
    {
        return $this->hasOne(Invoice::class, 'po_id');
    }
}