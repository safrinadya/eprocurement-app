@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="font-weight-bold mb-0">
                Kelola Pengguna
            </h3>
            <small class="text-muted">
                Daftar seluruh pengguna sistem
            </small>
        </div>
    </div>

    {{-- Card --}}
    <div class="card shadow-sm border-primary">

        <div class="card-header bg-white">

            <h5 class="font-weight-bold mb-0">
                Daftar Pengguna
            </h5>

        </div>

        <div class="card-body">
        {{-- Tombol Tambah Pengguna --}}
    
        <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('pengguna.create') }}"
            class="btn text-white"
            style="background:#1976D2; border-radius:6px;">

            <i class="fas fa-plus"></i>
            Tambah Pengguna

        </a>

        </div>

            {{-- Filter --}}
            <div class="row mb-4">

                <div class="col-md-4">

                    <div class="input-group">

                        <input
                            type="text"
                            id="searchInput"
                            class="form-control"
                            placeholder="Cari nama atau email">

                        <div class="input-group-append">

                            <span class="input-group-text">

                                <i class="fas fa-search"></i>

                            </span>

                        </div>

                    </div>

                </div>

                <div class="col-md-3">

                    <select
                        id="roleFilter"
                        class="form-control">

                        <option value="">
                            Semua Role
                        </option>

                        <option value="admin">
                            Admin
                        </option>

                        <option value="staff_pengadaan">
                            Staff
                        </option>

                        <option value="divisi_pemohon">
                            Divisi
                        </option>

                        <option value="vendor">
                            Vendor
                        </option>

                    </select>

                </div>

                <div class="col-md-3">

                    <select
                        id="statusFilter"
                        class="form-control">

                        <option value="">
                            Semua Status
                        </option>

                        <option value="aktif">
                            Aktif
                        </option>

                        <option value="nonaktif">
                            Nonaktif
                        </option>

                        <option value="pending">
                            Pending
                        </option>

                        <option value="ditolak">
                            Ditolak
                        </option>

                    </select>

                </div>

            </div>

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-bordered text-center align-middle">

                    <thead style="background:#F4F4F4">

                        <tr>

                            <th>No.</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th width="170">Aksi</th>

                        </tr>

                    </thead>

                    <tbody id="tableBody">

                    @forelse($users as $user)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $user->name }}</td>

                            <td>{{ $user->email }}</td>

                            <td>

                                @switch($user->role)

                                    @case('admin')

                                        <span class="badge px-3 py-2"
                                            style="background:#FFF1C9;color:#A97700;">
                                            Admin
                                        </span>

                                    @break

                                    @case('staff_pengadaan')

                                        <span class="badge px-3 py-2"
                                            style="background:#BFE3FF;color:#0056B3;">
                                            Staff
                                        </span>

                                    @break

                                    @case('divisi_pemohon')

                                        <span class="badge px-3 py-2"
                                            style="background:#DCD2FF;color:#5E35B1;">
                                            Divisi
                                        </span>

                                    @break

                                    @default

                                        <span class="badge px-3 py-2"
                                            style="background:#E0E0E0;color:#555;">
                                            Vendor
                                        </span>

                                @endswitch

                            </td>

                            <td>

                                @if($user->status=='aktif')

                                    <span class="badge px-3 py-2"
                                        style="background:#D8F5DD;color:#0B7A33;">
                                        Aktif
                                    </span>

                                @elseif($user->status=='nonaktif')

                                    <span class="badge px-3 py-2"
                                        style="background:#FFDADA;color:#C62828;">
                                        Nonaktif
                                    </span>

                                @elseif($user->status=='pending')

                                    <span class="badge px-3 py-2"
                                        style="background:#FFF3CD;color:#856404;">
                                        Pending
                                    </span>

                                @else

                                    <span class="badge px-3 py-2"
                                        style="background:#F8D7DA;color:#721C24;">
                                        Ditolak
                                    </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('pengguna.show',$user->id) }}"
                                    class="btn btn-outline-warning btn-sm">

                                    <i class="far fa-file-alt"></i>

                                </a>

                                <a href="{{ route('pengguna.edit',$user->id) }}"
                                    class="btn btn-outline-primary btn-sm">

                                    <i class="fas fa-pen"></i>

                                </a>

                                <button
                                    class="btn btn-outline-danger btn-sm"
                                    data-toggle="modal"
                                    data-target="#confirmationDelete-{{ $user->id }}">

                                    <i class="far fa-trash-alt"></i>

                                </button>

                            </td>

                        </tr>

                        @include('page.pengguna.confirmation_delete')

                    @empty

                        <tr>

                            <td colspan="6">

                                Tidak ada data pengguna

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

const searchInput=document.getElementById("searchInput");
const roleFilter=document.getElementById("roleFilter");
const statusFilter=document.getElementById("statusFilter");

function filterTable(){

let keyword=searchInput.value.toLowerCase();
let role=roleFilter.value.toLowerCase();
let status=statusFilter.value.toLowerCase();

document.querySelectorAll("#tableBody tr").forEach(function(row){

let text=row.innerText.toLowerCase();

let cocokSearch=text.includes(keyword);
let cocokRole=role=="" || text.includes(role);
let cocokStatus=status=="" || text.includes(status);

row.style.display=(cocokSearch && cocokRole && cocokStatus)
?"":"none";

});

}

searchInput.addEventListener("keyup",filterTable);
roleFilter.addEventListener("change",filterTable);
statusFilter.addEventListener("change",filterTable);

</script>

@endsection