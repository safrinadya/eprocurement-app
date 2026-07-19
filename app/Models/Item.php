<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_item',
        'nama_item',
        'jenis_item',
        'kategori',
        'satuan',
        'stok',
        'estimasi_harga',
        'status',
    ];

    protected $casts = [
        'estimasi_harga' => 'decimal:2',
    ];

    public function detail_permintaans()
    {
        return $this->hasMany(DetailPermintaan::class, 'item_id');
    }

    public function scopeBarang($query)
    {
        return $query->where('jenis_item', 'barang');
    }

    public function scopeJasa($query)
    {
        return $query->where('jenis_item', 'jasa');
    }

    public function scopeSearch($query, $keyword)
    {
        if (!$keyword) {
            return $query;
        }

        return $query->where(function ($q) use ($keyword) {
            $q->where('kode_item', 'like', "%{$keyword}%")
              ->orWhere('nama_item', 'like', "%{$keyword}%")
              ->orWhere('kategori', 'like', "%{$keyword}%");
        });
    }

    public function scopeKategori($query, $kategori)
    {
        return $kategori
            ? $query->where('kategori', $kategori)
            : $query;
    }

    public function scopeSatuan($query, $satuan)
    {
        return $satuan
            ? $query->where('satuan', $satuan)
            : $query;
    }

    public function getEstimasiHargaFormatAttribute()
    {
        return $this->estimasi_harga
            ? 'Rp ' . number_format($this->estimasi_harga,0,',','.')
            : '-';
    }

    public function getStatusLabelAttribute()
    {
        if ($this->jenis_item == 'barang') {
            return $this->stok > 0
                ? 'Aktif'
                : 'Habis';
        }

        return $this->status == 'aktif'
            ? 'Aktif'
            : 'Nonaktif';
    }
}