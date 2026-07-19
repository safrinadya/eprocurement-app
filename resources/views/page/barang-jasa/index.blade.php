@extends('layouts.app')
 
@section('content')
<div class="container-fluid">
 
    {{-- Heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-weight-bold mb-0">
                Daftar Barang & Jasa
            </h3>
            <small class="text-muted">
                Kelola data item
            </small>
        </div>
    </div>
 
    {{-- Card --}}
    <div class="card shadow-sm border-0">
 
        <div class="card-header bg-white border-bottom-0 pb-0">
 
            {{-- Tabs Barang / Jasa --}}
            <ul class="nav nav-tabs" id="barangJasaTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold" id="barang-tab" data-toggle="tab"
                        href="#barang" role="tab" aria-controls="barang" aria-selected="true">
                        Barang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold text-dark" id="jasa-tab" data-toggle="tab"
                        href="#jasa" role="tab" aria-controls="jasa" aria-selected="false">
                        Jasa
                    </a>
                </li>
            </ul>
 
        </div>
 
        <div class="card-body">
 
            <div class="tab-content" id="barangJasaTabContent">
 
                {{-- ================= TAB BARANG ================= --}}
                <div class="tab-pane fade show active" id="barang" role="tabpanel" aria-labelledby="barang-tab">
 
                    {{-- Tombol Tambah Barang --}}
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{ route('item.create', ['jenis' => 'barang']) }}">
                            class="btn text-white"
                            style="background:#1976D2; border-radius:6px;">
                            <i class="fas fa-plus"></i>
                            Tambah Barang
                        </a>
                    </div>
 
                    {{-- Filter Barang --}}
                    <div class="row mb-4">
 
                        <div class="col-md-5">
                            <div class="input-group">
                                <input
                                    type="text"
                                    id="searchInputBarang"
                                    class="form-control"
                                    placeholder="Cari nama barang, kode, atau kategori barang...">
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
 
                        <div class="col-md-3">
                            <select id="kategoriFilterBarang" class="form-control">
                                <option value="">Semua Kategori</option>
                                <option value="perpipaan">Perpipaan</option>
                                <option value="meteran">Meteran Air</option>
                                <option value="komputer">IT</option>
                                <option value="atk">ATK</option>
                            </select>
                        </div>
 
                        <div class="col-md-3">
                            <select id="satuanFilterBarang" class="form-control">
                                <option value="">Semua Satuan</option>
                                <option value="rim">Meter</option>
                                <option value="unit">Unit</option>
                                <option value="unit">Unit</option>
                                <option value="pcs">Pcs</option>
                            </select>
                        </div>
 
                    </div>
 
                    {{-- Table Barang --}}
                    <div class="table-responsive">
                        <table class="table table-bordered text-center align-middle">
                            <thead style="background:#F4F4F4">
                                <tr>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Satuan</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
 
                            <tbody id="tableBodyBarang">
                            @forelse($barangs as $item)
                                <tr>
                                    <td>{{ $item->kode }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{{ $item->satuan }}</td>
                                    <td>{{ $item->stok }}</td>
                                    <td>
                                        @if($item->stok > 0)
                                            <span class="badge px-3 py-2"
                                                style="background:#D8F5DD;color:#0B7A33;">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="badge px-3 py-2"
                                                style="background:#FFDADA;color:#C62828;">
                                                Habis
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('barang.edit', $item->id) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button
                                            class="btn btn-outline-danger btn-sm"
                                            data-toggle="modal"
                                            data-target="#confirmationDeleteBarang-{{ $item->id }}">
                                            <i class="far fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
 
                                @include('page.barang & jasa.confirmation_delete')
 
                            @empty
                                <tr>
                                    <td colspan="7">
                                        Tidak ada data barang
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
 
                    @if(isset($barangs) && method_exists($barangs, 'total'))
                        <small class="text-muted">
                            Menampilkan {{ $barangs->firstItem() }}-{{ $barangs->lastItem() }} dari {{ $barangs->total() }} data
                        </small>
                    @endif
 
                </div>
 
                    {{-- ================= TAB JASA (table saja, bagian yang berubah) ================= --}}
<div class="table-responsive">
    <table class="table table-bordered text-center align-middle">
        <thead style="background:#F4F4F4">
            <tr>
                <th>Kode Jasa</th>
                <th>Nama Jasa</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Estimasi Harga</th>
                <th>Status</th>
                <th width="120">Aksi</th>
            </tr>
        </thead>

        <tbody id="tableBodyJasa">
        @forelse($jasas as $item)
            <tr>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->satuan }}</td>
                <td>{{ $item->estimasi_harga_format }}</td>
                <td>
                    @if($item->status == 'aktif')
                        <span class="badge px-3 py-2"
                            style="background:#D8F5DD;color:#0B7A33;">
                            Aktif
                        </span>
                    @else
                        <span class="badge px-3 py-2"
                            style="background:#FFDADA;color:#C62828;">
                            Nonaktif
                        </span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('item.edit', $item->id) }}"
                        class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-pen"></i>
                    </a>
                    <button
                        class="btn btn-outline-danger btn-sm"
                        data-toggle="modal"
                        data-target="#confirmationDeleteJasa-{{ $item->id }}">
                        <i class="far fa-trash-alt"></i>
                    </button>
                </td>
            </tr>

            @include('page.barang-jasa.confirmation_delete')

        @empty
            <tr>
                <td colspan="7">
                    Tidak ada data jasa
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
 
                    @if(isset($jasas) && method_exists($jasas, 'total'))
                        <small class="text-muted">
                            Menampilkan {{ $jasas->firstItem() }}-{{ $jasas->lastItem() }} dari {{ $jasas->total() }} data
                        </small>
                    @endif
 
                </div>
 
            </div>
 
        </div>
 
    </div>
 
</div>
 
<style>
    #barangJasaTab .nav-link.active {
        color: #1976D2;
        border-bottom: 2px solid #1976D2;
        background: transparent;
    }
    #barangJasaTab .nav-link {
        border: none;
    }
</style>
 
<script>
// ---- Filter Tabel Barang ----
const searchInputBarang = document.getElementById("searchInputBarang");
const kategoriFilterBarang = document.getElementById("kategoriFilterBarang");
const satuanFilterBarang = document.getElementById("satuanFilterBarang");
 
function filterTableBarang() {
    let keyword = searchInputBarang.value.toLowerCase();
    let kategori = kategoriFilterBarang.value.toLowerCase();
    let satuan = satuanFilterBarang.value.toLowerCase();
 
    document.querySelectorAll("#tableBodyBarang tr").forEach(function (row) {
        let text = row.innerText.toLowerCase();
 
        let cocokSearch = text.includes(keyword);
        let cocokKategori = kategori == "" || text.includes(kategori);
        let cocokSatuan = satuan == "" || text.includes(satuan);
 
        row.style.display = (cocokSearch && cocokKategori && cocokSatuan) ? "" : "none";
    });
}
 
searchInputBarang.addEventListener("keyup", filterTableBarang);
kategoriFilterBarang.addEventListener("change", filterTableBarang);
satuanFilterBarang.addEventListener("change", filterTableBarang);
 
// ---- Filter Tabel Jasa ----
const searchInputJasa = document.getElementById("searchInputJasa");
const kategoriFilterJasa = document.getElementById("kategoriFilterJasa");
const satuanFilterJasa = document.getElementById("satuanFilterJasa");
 
function filterTableJasa() {
    let keyword = searchInputJasa.value.toLowerCase();
    let kategori = kategoriFilterJasa.value.toLowerCase();
    let satuan = satuanFilterJasa.value.toLowerCase();
 
    document.querySelectorAll("#tableBodyJasa tr").forEach(function (row) {
        let text = row.innerText.toLowerCase();
 
        let cocokSearch = text.includes(keyword);
        let cocokKategori = kategori == "" || text.includes(kategori);
        let cocokSatuan = satuan == "" || text.includes(satuan);
 
        row.style.display = (cocokSearch && cocokKategori && cocokSatuan) ? "" : "none";
    });
}
 
searchInputJasa.addEventListener("keyup", filterTableJasa);
kategoriFilterJasa.addEventListener("change", filterTableJasa);
satuanFilterJasa.addEventListener("change", filterTableJasa);
</script>
 
@endsection
 
