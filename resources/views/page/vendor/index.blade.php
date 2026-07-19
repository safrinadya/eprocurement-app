@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h3 class="fw-bold mb-4">
        Verifikasi Vendor
    </h3>

    <div class="row">

        <!-- ===========================
            PANEL KIRI
        ============================-->

        @if($selectedVendor)
            <div class="col-lg-8">
        @else
            <div class="col-lg-12">
        @endif

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    {{-- Tombol Tambah Vendor Manual --}}
                    <div class="d-flex justify-content-end mb-3">

                        <button
                            type="button"
                            class="btn btn-primary btn-sm"
                            data-toggle="modal"
                            data-target="#modalTambahVendor">

                            <i class="fas fa-plus"></i>
                            Tambah Vendor Manual
                        </button>

                    </div>

                    {{-- Filter Role --}}
                    <div class="row mb-3">

                        <div class="col-md-4">

                            <select class="form-control">
                                <option>Semua Role</option>
                                <option>Vendor</option>
                            </select>

                        </div>

                    </div>

                    <table class="table table-bordered">

                        <thead class="text-center">
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>Role</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        @foreach($vendors as $vendor)

                            <tr>

                                <td>{{ $vendor->user->name }}</td>

                                <td>Vendor</td>

                                <td>{{ $vendor->created_at->format('d M Y H:i') }}</td>

                                <td class="text-center">
                                    @if($vendor->status == 'menunggu')
                                        <span class="badge badge-warning">Menunggu</span>
                                    @elseif($vendor->status == 'terverifikasi')
                                        <span class="badge badge-success">Terverifikasi</span>
                                    @elseif($vendor->status == 'ditolak')
                                        <span class="badge badge-danger">Ditolak</span>
                                    @elseif($vendor->status == 'dikembalikan')
                                        <span class="badge badge-secondary">Dikembalikan</span>
                                    @endif
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('vendor.show', $vendor->id) }}"
                                        class="btn btn-outline-warning btn-sm">
                                        <i class="far fa-file-alt"></i>
                                    </a>

                                    <a href="{{ route('vendor.edit', $vendor->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <button
                                        class="btn btn-sm btn-outline-danger"
                                        data-toggle="modal"
                                        data-target="#delete{{ $vendor->id }}">
                                        <i class="far fa-trash-alt"></i>
                                    </button>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- ======================================
MODAL TAMBAH VENDOR MANUAL
======================================= -->

<div class="modal fade" id="modalTambahVendor" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form action="{{ route('vendor.store') }}" method="POST">
                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">
                        Tambah Vendor Manual
                    </h5>

                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>

                <div class="modal-body">

                    <h6 class="fw-bold mb-3">
                        Informasi Vendor
                    </h6>

                    <div class="mb-3">
                        <label>Nama Perusahaan</label>
                        <input
                            type="text"
                            name="vendor_name"
                            class="form-control"
                            placeholder="Masukkan nama perusahaan"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>NPWP</label>
                        <input
                            type="text"
                            name="npwp"
                            class="form-control"
                            placeholder="Masukkan NPWP"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Alamat Perusahaan</label>
                        <textarea
                            name="address"
                            class="form-control"
                            rows="3"
                            placeholder="Masukkan alamat perusahaan"
                            required></textarea>
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <label>No. HP</label>
                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                placeholder="Masukkan no hp">
                        </div>

                        <div class="col-md-6">
                            <label>Email Perusahaan</label>
                            <input
                                type="email"
                                name="company_email"
                                class="form-control"
                                placeholder="Masukkan email perusahaan">
                        </div>

                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">
                        Informasi Akun
                    </h6>

                    <div class="mb-3">
                        <label>Nama Pengguna</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Masukkan nama pengguna"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Role</label>
                        <input
                            type="text"
                            class="form-control"
                            value="Vendor"
                            readonly>
                        <input type="hidden" name="role" value="vendor">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>
                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        data-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan Vendor
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- ======================================
MODAL BERHASIL DIAKTIFKAN
======================================= -->

<div class="modal fade" id="modalAktif" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-body text-center p-5">

                <div class="mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size:80px;"></i>
                </div>

                <h3 class="fw-bold">Berhasil Diaktifkan</h3>

                <p>
                    Vendor
                    <strong>{{ session('aktif') }}</strong>
                    berhasil diaktifkan kembali.
                </p>

                <button class="btn btn-primary px-5" data-dismiss="modal">
                    OK
                </button>

            </div>

        </div>

    </div>

</div>

<!-- ======================================
MODAL BERHASIL DINONAKTIFKAN
======================================= -->

<div class="modal fade" id="modalNonaktif" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-body text-center p-5">

                <div class="mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size:80px;"></i>
                </div>

                <h3 class="fw-bold">Berhasil Dinonaktifkan</h3>

                <p>
                    Vendor
                    <strong>{{ session('nonaktif') }}</strong>
                    berhasil dinonaktifkan.
                </p>

                <button class="btn btn-primary px-5" data-dismiss="modal">
                    OK
                </button>

            </div>

        </div>

    </div>

</div>

@if(session('aktif'))
<script>
document.addEventListener("DOMContentLoaded", function () {
    $('#modalAktif').modal('show');
});
</script>
@endif

@if(session('nonaktif'))
<script>
document.addEventListener("DOMContentLoaded", function () {
    $('#modalNonaktif').modal('show');
});
</script>
@endif

@endsection