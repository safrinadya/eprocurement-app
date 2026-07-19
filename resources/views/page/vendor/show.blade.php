<!-- ===========================
    PANEL KANAN
===========================-->

<div class="col-lg-4">

@if($selectedVendor)

    <div class="card shadow-sm border-0">

        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center">

                <h4 class="mb-0">
                    Informasi Pendaftaran
                </h4>

                @if($selectedVendor->status == 'menunggu')

                    <span class="badge badge-warning">
                        Menunggu Verifikasi
                    </span>

                @elseif($selectedVendor->status == 'terverifikasi')

                    <span class="badge badge-success">
                        Terverifikasi
                    </span>

                @elseif($selectedVendor->status == 'ditolak')

                    <span class="badge badge-danger">
                        Ditolak
                    </span>

                @elseif($selectedVendor->status == 'dikembalikan')

                    <span class="badge badge-secondary">
                        Dikembalikan
                    </span>

                @endif

            </div>

            <hr>

            {{-- Informasi Vendor --}}
            <table class="table table-borderless">

                <tr>
                    <td width="45%">Nama Lengkap</td>
                    <td>{{ $selectedVendor->user->name }}</td>
                </tr>

                <tr>
                    <td>Nama Perusahaan</td>
                    <td>{{ $selectedVendor->vendor_name }}</td>
                </tr>

                <tr>
                    <td>NPWP</td>
                    <td>{{ $selectedVendor->npwp }}</td>
                </tr>

                <tr>
                    <td>Alamat</td>
                    <td>{{ $selectedVendor->address }}</td>
                </tr>

                <tr>
                    <td>No. HP</td>
                    <td>{{ $selectedVendor->phone }}</td>
                </tr>

                <tr>
                    <td>Tanggal Daftar</td>
                    <td>{{ $selectedVendor->created_at->format('d M Y H:i') }}</td>
                </tr>

                <tr>
                    <td>Status Akun</td>

                    <td>

                        @if($selectedVendor->user->status == 'aktif')

                            <span class="badge badge-success">
                                Aktif
                            </span>

                        @else

                            <span class="badge badge-danger">
                                Nonaktif
                            </span>

                        @endif

                    </td>

                </tr>

            </table>

            <hr>

            <h5 class="mb-3">
                Dokumen Pendukung
            </h5>

            {{-- =========================
                KTP
            ==========================--}}
            <div class="d-flex justify-content-between mb-3">

                <span>KTP</span>

                @if($selectedVendor->ktp_file)

                    <div>

                        <a href="{{ asset('storage/'.$selectedVendor->ktp_file) }}"
                           target="_blank">

                            <i class="far fa-eye"></i>

                        </a>

                        <a href="{{ asset('storage/'.$selectedVendor->ktp_file) }}"
                           download>

                            <i class="fas fa-download"></i>

                        </a>

                    </div>

                @else

                    <span class="text-muted">
                        Belum diupload
                    </span>

                @endif

            </div>

            {{-- NPWP --}}
            <div class="d-flex justify-content-between mb-3">

                <span>NPWP</span>

                @if($selectedVendor->npwp_file)

                    <div>

                        <a href="{{ asset('storage/'.$selectedVendor->npwp_file) }}"
                           target="_blank">

                            <i class="far fa-eye"></i>

                        </a>

                        <a href="{{ asset('storage/'.$selectedVendor->npwp_file) }}"
                           download>

                            <i class="fas fa-download"></i>

                        </a>

                    </div>

                @else

                    <span class="text-muted">
                        Belum diupload
                    </span>

                @endif

            </div>

            {{-- NIB --}}
            <div class="d-flex justify-content-between mb-3">

                <span>NIB</span>

                @if($selectedVendor->nib_file)

                    <div>

                        <a href="{{ asset('storage/'.$selectedVendor->nib_file) }}"
                           target="_blank">

                            <i class="far fa-eye"></i>

                        </a>

                        <a href="{{ asset('storage/'.$selectedVendor->nib_file) }}"
                           download>

                            <i class="fas fa-download"></i>

                        </a>

                    </div>

                @else

                    <span class="text-muted">
                        Belum diupload
                    </span>

                @endif

            </div>

            {{-- Akta --}}
            <div class="d-flex justify-content-between mb-4">

                <span>Akta</span>

                @if($selectedVendor->akta_file)

                    <div>

                        <a href="{{ asset('storage/'.$selectedVendor->akta_file) }}"
                           target="_blank">

                            <i class="far fa-eye"></i>

                        </a>

                        <a href="{{ asset('storage/'.$selectedVendor->akta_file) }}"
                           download>

                            <i class="fas fa-download"></i>

                        </a>

                    </div>

                @else

                    <span class="text-muted">
                        Belum diupload
                    </span>

                @endif

            </div>

            <hr>

            {{-- Tombol Verifikasi --}}
            <div class="d-flex justify-content-between mb-3">

                <form action="{{ route('vendor.tolak',$selectedVendor->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <button class="btn btn-outline-danger">
                        Tolak
                    </button>
                </form>

                <form action="{{ route('vendor.kembalikan',$selectedVendor->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <button class="btn btn-outline-secondary">
                        Kembalikan
                    </button>
                </form>

                <form action="{{ route('vendor.verifikasi',$selectedVendor->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <button class="btn btn-success">
                        Verifikasi
                    </button>
                </form>

            </div>

            {{-- Tombol Aktif / Nonaktif --}}
            <div class="mb-3">

                @if($selectedVendor->user->status == 'aktif')

                    <form action="{{ route('vendor.nonaktif',$selectedVendor->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <button
                            class="btn btn-danger btn-block w-100">

                            Nonaktifkan Vendor

                        </button>

                    </form>

                @else

                    <form action="{{ route('vendor.aktif',$selectedVendor->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <button
                            class="btn btn-success btn-block w-100">

                            Aktifkan Vendor

                        </button>

                    </form>

                @endif

            </div>

            {{-- Tombol Kembali --}}
            <a href="{{ route('vendor.index') }}"
               class="btn btn-secondary w-100">

                <i class="fas fa-arrow-left"></i>

                Kembali

            </a>

        </div>

    </div>

    @endif

</div>