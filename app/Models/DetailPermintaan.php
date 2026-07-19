<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPermintaan extends Model
{
    protected $fillable = [
        'permintaan_id',
        'item_id',
        'spesifikasi',
        'jumlah',
    ];

    public function Pengadaans()
    {
        return $this->belongsTo(Pengadaan::class, 'permintaan_id');
    }

    public function items()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}