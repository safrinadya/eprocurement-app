<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanPengadaan extends Model
{
    protected $fillable = [
        'user_id',
        'tgl_kebutuhan',
        'status',
    ];

    public function users()
    {
        return $this->belongsTo(User::class);
    }

    public function detail_permintaans()
    {
        return $this->hasMany(DetailPermintaan::class, 'permintaan_id');
    }

    public function penawaran_hargas()
    {
        return $this->hasMany(PenawaranHarga::class, 'permintaan_id');
    }
}