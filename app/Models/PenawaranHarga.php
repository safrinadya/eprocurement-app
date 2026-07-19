<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenawaranHarga extends Model
{
    protected $fillable = [
        'permintaan_id',
        'vendor_id',
        'tgl_penawaran',
        'total_harga',
        'status',
    ];

    public function Pengadaans()
    {
        return $this->belongsTo(Pengadaan::class, 'permintaan_id');
    }

    public function vendors()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function purchase_orders()
    {
        return $this->hasOne(PurchaseOrder::class, 'penawaran_id');
    }
}