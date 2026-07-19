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

    <form action="{{ route('pengguna.update',$user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card shadow border-0">

            {{-- Header --}}
            <div class="card-header bg-white">

                <h4 class="font-weight-bold mb-1">
                    Edit Pengguna
                </h4>

                <small class="text-muted">
                    Ubah informasi pengguna yang dipilih.
                </small>

            </div>

            {{-- Body --}}
            <div class="card-body">

                <div class="row">

                    {{-- KOLOM KIRI --}}
                    <div class="col-md-6">

                        {{-- Nama --}}
                        <div class="form-group">

                            <label>Nama Lengkap</label>

                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name',$user->name) }}"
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
                                value="{{ old('email',$user->email) }}"
                                placeholder="Masukkan email">

                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                        {{-- Role --}}
                        <div class="form-group">

                            <label>Role</label>

                            <select
                                name="role"
                                class="form-control">

                                <option value="">Pilih Role</option>

                                <option value="admin"
                                    {{ old('role',$user->role)=='admin'?'selected':'' }}>
                                    Admin
                                </option>

                                <option value="staff_pengadaan"
                                    {{ old('role',$user->role)=='staff_pengadaan'?'selected':'' }}>
                                    Staff Pengadaan
                                </option>

                                <option value="divisi_pemohon"
                                    {{ old('role',$user->role)=='divisi_pemohon'?'selected':'' }}>
                                    Divisi Pemohon
                                </option>

                                <option value="vendor"
                                    {{ old('role',$user->role)=='vendor'?'selected':'' }}>
                                    Vendor
                                </option>

                            </select>

                        </div>

                        {{-- Password --}}
                        <div class="form-group">

                            <label>Password Baru</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Kosongkan jika tidak diubah">

                            <small class="text-muted">
                                Biarkan kosong apabila password tidak ingin diubah.
                            </small>

                        </div>

                    </div>

                    {{-- KOLOM KANAN --}}
                    <div class="col-md-6">

                        {{-- Username --}}
                        <div class="form-group">

                            <label>Username</label>

                            <input
                                type="text"
                                name="username"
                                class="form-control @error('username') is-invalid @enderror"
                                value="{{ old('username',$user->username) }}"
                                placeholder="Masukkan username">

                            @error('username')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                        {{-- No. HP — sekarang auto terisi --}}
                        <div class="form-group mt-3">

                                <label>No. HP</label>

                                    <input
                                        type="text"
                                        name="no_hp"
                                        class="form-control @error('no_hp') is-invalid @enderror"
                                        value="{{ old('no_hp', $user->no_hp) }}"
                                        placeholder="Masukkan no. hp">

                                @error('no_hp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                        </div>

                        {{-- Jabatan --}}
                        <div class="form-group mt-3">

                                <label>Jabatan</label>

                                    <select
                                        name="jabatan"
                                        class="form-control">

                                <option value="" {{ old('jabatan', $user->jabatan) == '' ? 'selected' : '' }}>
                                    Pilih Jabatan
                                </option>
                                <option value="Staff" {{ old('jabatan', $user->jabatan) == 'Staff' ? 'selected' : '' }}>
                                    Staff
                                </option>
                                <option value="Supervisor" {{ old('jabatan', $user->jabatan) == 'Supervisor' ? 'selected' : '' }}>
                                    Supervisor
                                </option>
                                <option value="Manager" {{ old('jabatan', $user->jabatan) == 'Manager' ? 'selected' : '' }}>
                                    Manager
                                </option>
                                <option value="Admin" {{ old('jabatan', $user->jabatan) == 'Admin' ? 'selected' : '' }}>
                                    Admin
                                </option>

                                </select>

                        </div>
                        {{-- Status --}}
                        <div class="form-group">

                            <label>Status</label>

                            <select
                                name="status"
                                class="form-control">

                                <option value="aktif"
                                    {{ old('status',$user->status)=='aktif'?'selected':'' }}>
                                    Aktif
                                </option>

                                <option value="nonaktif"
                                    {{ old('status',$user->status)=='nonaktif'?'selected':'' }}>
                                    Nonaktif
                                </option>

                                <option value="pending"
                                    {{ old('status',$user->status)=='pending'?'selected':'' }}>
                                    Pending
                                </option>

                                <option value="ditolak"
                                    {{ old('status',$user->status)=='ditolak'?'selected':'' }}>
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

                    <i class="fas fa-save mr-1"></i>

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </form>

</div>

@endsection