@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengguna.store') }}" method="POST">
        @csrf

        <div class="card shadow border-0">

            {{-- Header --}}
            <div class="card-header bg-white">

                <h4 class="font-weight-bold mb-1">
                    Menambah Pengguna
                </h4>

                <small class="text-muted">
                    Isi formulir di bawah ini untuk menambahkan pengguna baru
                </small>

            </div>

            {{-- Body --}}
            <div class="card-body">

                <div class="row">

                    {{-- KIRI --}}
                    <div class="col-md-6">

                        {{-- Nama --}}
                        <div class="form-group">

                            <label>Nama Lengkap</label>

                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap">

                            @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                        {{-- Email --}}
                        <div class="form-group">

                            <label>Email</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email">

                        </div>

                        {{-- Departemen / Unit Kerja --}}
                        <div class="form-group mt-3">

                            <label>Departemen / Unit Kerja</label>

                                <select
                                    name="department"
                                    class="form-control">

                                    <option value="">Pilih Departemen</option>
                                    <option value="Keuangan">Keuangan</option>
                                    <option value="IT">IT</option>
                                    <option value="Pengadaan">Pengadaan</option>
                                    <option value="Operasional">Operasional</option>
                                </select>

                        </div>

                        {{-- Role --}}
                        <div class="form-group">

                            <label>Role</label>

                            <select
                                name="role"
                                class="form-control">

                                <option value="">Pilih Role</option>

                                <option value="admin">
                                    Admin
                                </option>

                                <option value="staff_pengadaan">
                                    Staff Pengadaan
                                </option>

                                <option value="divisi_pemohon">
                                    Divisi Pemohon
                                </option>

                                <option value="vendor">
                                    Vendor
                                </option>

                            </select>

                        </div>

                        {{-- Password --}}
                        <div class="form-group">

                            <label>Password Sementara</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password sementara">

                            <small class="text-muted">
                                Password digunakan saat login pertama.
                            </small>

                        </div>

                    </div>

                    {{-- KANAN --}}
                    <div class="col-md-6">

                        {{-- Username --}}
                        <div class="form-group">

                            <label>Username</label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username">

                        </div>

                        {{-- No HP --}}

                        <div class="form-group mt-3">

                            <label>No. HP</label>

                            <input
                                type="text"
                                name="no_hp"
                                class="form-control"
                                value="{{ old('no_hp') }}"
                                placeholder="Masukkan no. hp">

                        </div>

                        {{-- Jabatan --}}
                        <div class="form-group mt-3">
                        <label>Jabatan</label>
                        <select
                            name="jabatan"
                            class="form-control">

                                <option value="">Pilih Jabatan</option>
                                <option>Staff</option>
                                <option>Supervisor</option>
                                <option>Manager</option>
                                <option>Admin</option>
                        </select>

                        {{-- Status --}}
                        <div class="form-group">

                            <label>Status</label>

                            <select
                                name="status"
                                class="form-control">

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

                </div>

            </div>

            {{-- Footer --}}
            <div class="card-footer bg-white text-right">

                <a
                    href="{{ route('pengguna.index') }}"
                    class="btn btn-secondary">

                    Batal

                </a>

                <button
                    type="submit"
                    class="btn btn-primary">

                    <i class="fas fa-save"></i>

                    Simpan Pengguna

                </button>

            </div>

        </div>

    </form>

</div>

@endsection