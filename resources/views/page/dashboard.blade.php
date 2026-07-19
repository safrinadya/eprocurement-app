@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- SUMMARY CARD --}}
    <div class="row mb-4">

        {{-- Total Request --}}
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">

                    <img src="{{ asset('img/request.png') }}"
                        width="48"
                        class="me-3">

                    <div>
                        <h6 class="mb-1 fw-bold">Total Request</h6>
                        <h4 class="fw-bold mb-0">12</h4>
                        <small class="text-muted">
                            Menunggu persetujuan
                        </small>
                    </div>

                </div>
            </div>
        </div>

        {{-- Purchase Order --}}
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">

                    <img src="{{ asset('img/po.png') }}"
                        width="48"
                        class="me-3">

                    <div>
                        <h6 class="mb-1 fw-bold">Purchase Order</h6>
                        <h4 class="fw-bold mb-0">8</h4>
                        <small class="text-muted">
                            Dalam proses
                        </small>
                    </div>

                </div>
            </div>
        </div>

        {{-- Invoice --}}
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">

                    <img src="{{ asset('img/invoice.png') }}"
                        width="48"
                        class="me-3">

                    <div>
                        <h6 class="mb-1 fw-bold">Invoice</h6>
                        <h4 class="fw-bold mb-0">5</h4>
                        <small class="text-muted">
                            Menunggu pembayaran
                        </small>
                    </div>

                </div>
            </div>
        </div>

        {{-- Vendor --}}
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">

                    <img src="{{ asset('img/vendor.png') }}"
                        width="48"
                        class="me-3">

                    <div>
                        <h6 class="mb-1 fw-bold">Total Vendor</h6>
                        <h4 class="fw-bold mb-0">25</h4>
                        <small class="text-muted">
                            Total vendor aktif
                        </small>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- BARIS KEDUA --}}
    <div class="row">

        {{-- PO TERBARU --}}
        <div class="col-lg-8 mb-4">

            <div class="card rounded-3"
                style="border:1px solid #000;">

                <div class="card-header bg-white border-0">

                    <div class="d-flex justify-content-between">

                        <h4 class="mb-0">PO Terbaru</h4>

                        <a href="#" class="text-decoration-none">
                            Lihat Semua
                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <table class="table table-bordered text-center align-middle">

                        <thead class="table-light">

                        <tr>

                            <th>No. PO</th>
                            <th>Vendor</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>

                        </tr>

                        </thead>

                        <tbody>

                        <tr>

                            <td>PO-0126</td>
                            <td>PT Sinar Cahya</td>
                            <td>20/04/26</td>
                            <td>Rp75.000.000</td>

                            <td>
                                <span class="badge px-3 py-2"
                                      style="background-color:#DDF7E3;
                                      color:#075F27;
                                      border-radius:20px;
                                      font-weight:500;">
                                            Dalam Proses
                                </span>
                            </td>

                        </tr>

                        <tr>

                            <td>PO-0226</td>
                            <td>PT Adi Jaya</td>
                            <td>30/04/26</td>
                            <td>Rp45.500.000</td>

                            <td>
                                <span class="badge px-3 py-2"
                                      style="background-color:#ACD9FB;
                                      color:#2078CF;
                                      border-radius:20px;
                                      font-weight:500;">
                                            Disetujui
                                </span>
                            </td>

                        </tr>

                        <tr>

                            <td>PO-0326</td>
                            <td>CV Mandiri Selalu</td>
                            <td>15/05/26</td>
                            <td>Rp25.500.000</td>

                            <td>
                                <span class="badge px-3 py-2"
                                      style="background-color:#CCCCFF;
                                      color:#5C3CA8;
                                      border-radius:20px;
                                      font-weight:500;">
                                            Selesai
                                </span>
                            </td>

                        </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- AKTIVITAS --}}
        <div class="col-lg-4 mb-4">

            <div class="card rounded-3"
                style="border:1px solid #000;">

                <div class="card-header bg-white border-0">

                    <div class="d-flex justify-content-between">

                        <h4 class="mb-0">
                            Aktivitas Terakhir
                        </h4>

                        <a href="#">
                            Lihat Semua
                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <p>✅ Admin menyetujui PO-0226</p>
                    <small class="text-muted">24 Apr 2026</small>

                    <hr>

                    <p>📄 Vendor PT Sinar Cahya mengajukan penawaran</p>
                    <small class="text-muted">24 Apr 2026</small>

                    <hr>

                    <p>🛒 Staff membuat permintaan PR-02-2026</p>
                    <small class="text-muted">24 Apr 2026</small>

                </div>

            </div>

        </div>

    </div>

    {{-- PENAWARAN TERBARU --}}
    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card rounded-3"
                style="border:1px solid #000;">

                <div class="card-header bg-white border-0">

                    <div class="d-flex justify-content-between">

                        <h4 class="mb-0">
                            Penawaran Terbaru
                        </h4>

                        <a href="#">
                            Lihat Semua
                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <table class="table table-bordered text-center">

                        <thead class="table-light">

                        <tr>

                            <th>No PR</th>
                            <th>Vendor</th>
                            <th>Barang/Jasa</th>
                            <th>Tanggal</th>
                            <th>Status</th>

                        </tr>

                        </thead>

                        <tbody>

                        <tr>

                            <td>PR-01-2026</td>
                            <td>PT Sinar Cahya</td>
                            <td>Laptop</td>
                            <td>20/04/26</td>

                            <td>
                                <span class="badge px-3 py-2"
                                      style="background-color:#ACD9FB;
                                      color:#2078CF;
                                      border-radius:20px;
                                      font-weight:500;">
                                            Baru
                                </span>
                            </td>

                        </tr>

                        <tr>

                            <td>PR-02-2026</td>
                            <td>PT Adi Jaya</td>
                            <td>Printer</td>
                            <td>30/04/26</td>

                            <td>
                                <span class="badge px-3 py-2"
                                      style="background-color:#ACD9FB;
                                      color:#2078CF;
                                      border-radius:20px;
                                      font-weight:500;">
                                            Baru 
                                </span>
                            </td>

                        </tr>

                        <tr>

                            <td>PR-03-2026</td>
                            <td>CV Mandiri Selalu</td>
                            <td>Charger Laptop</td>
                            <td>15/05/26</td>

                            <td>
                                <span class="badge px-3 py-2"
                                      style="background-color:#FFF6C7;
                                      color:#B17A2D;
                                      border-radius:20px;
                                      font-weight:500;">
                                            Diproses 
                                </span>
                            </td>

                        </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection