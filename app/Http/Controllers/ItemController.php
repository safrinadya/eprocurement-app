<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Menampilkan halaman "Kelola Barang & Jasa".
     * Satu tabel `items`, dipisah per tab lewat kolom `tipe`.
     */
    public function index(Request $request)
    {
        $barangs = Item::barang()
            ->search($request->search)
            ->kategori($request->kategori)
            ->satuan($request->satuan)
            ->latest()
            ->paginate(10, ['*'], 'barang_page');

        $jasas = Item::jasa()
            ->search($request->search)
            ->kategori($request->kategori)
            ->satuan($request->satuan)
            ->latest()
            ->paginate(10, ['*'], 'jasa_page');

        return view('page.barang-jasa.index', compact('barangs', 'jasas'));
    }

    public function create(Request $request)
{
    $tipe = $request->query('tipe','barang');

    return view('page.barang-jasa.create', compact('tipe'));
}

    /**
     * Simpan item baru (barang atau jasa).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'kode_item'=>'required|string|max:50|unique:items,kode_item',
            'nama_item'=>'required|string|max:255',
            'jenis_item'=>'required|in:barang,jasa',
            'kategori'=>'required|string|max:100',
            'satuan'=>'required|string|max:50',
            'stok'=>'nullable|required_if:jenis_item,barang|integer|min:0',
            'estimasi_harga'=>'nullable|required_if:jenis_item,jasa|numeric|min:0',
            'status'=>'required|in:aktif,nonaktif'
        ]); 

Item::create($validated);

        $label=$validated['jenis_item']=='barang'
            ? 'Barang'
            : 'Jasa';

        return redirect()
            ->route('item.index')
            ->with('success', "{$label} berhasil ditambahkan.");
    }

    /**
     * Form edit item.
     */
    public function edit(Item $item)
    {
        return view('page.barang-jasa.edit', compact('item'));
    }

    public function show(Item $item)
    {
    return view('page.barang-jasa.show', compact('item'));
    }
    /**
     * Update item.
     * Catatan: tipe tidak boleh diubah, jadi validasi stok/estimasi_harga
     * mengacu ke $item->tipe (data existing), bukan input request.
     */
    public function update(Request $request, Item $item)
    {
        $rules=[

            'kode_item'=>'required|string|max:50|unique:items,kode_item,'.$item->id,
            'nama_item'=>'required|string|max:255',
            'kategori'=>'required|string|max:100',
            'satuan'=>'required|string|max:50',
            'status'=>'required|in:aktif,nonaktif'
        ];

    if($item->jenis_item=='barang'){

    $rules['stok']='required|integer|min:0';

}else{

    $rules['estimasi_harga']='required|numeric|min:0';

}

$validated=$request->validate($rules);

$item->update($validated);

        $label = $item->tipe === 'barang' ? 'Barang' : 'Jasa';

        return redirect()
            ->route('item.index')
            ->with('success', "{$label} berhasil diperbarui.");
    }

    /**
     * Hapus item.
     */
    public function destroy(Item $item)
    {
    $label = $item->tipe == 'barang'
        ? 'Barang'
        : 'Jasa';

    $item->delete();

    return redirect()
        ->route('item.index')
        ->with('success', "$label berhasil dihapus.");
    }
    public function scopeBarang($query)
{
    return $query->where('tipe','barang');
}

public function scopeJasa($query)
{
    return $query->where('tipe','jasa');
}

public function scopeSearch($query,$search)
{
    if($search){
        $query->where(function($q) use($search){
            $q->where('kode_item','like',"%$search%")
              ->orWhere('nama_item','like',"%$search%");
        });
    }
}

public function scopeKategori($query,$kategori)
{
    if($kategori){
        $query->where('kategori',$kategori);
    }
}

public function scopeSatuan($query,$satuan)
{
    if($satuan){
        $query->where('satuan',$satuan);
    }
}
}