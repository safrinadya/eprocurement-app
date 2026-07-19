@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0" style="border-radius:16px;">

        {{-- Header --}}
        <div class="px-4 py-4">
            <h3 class="font-weight-bold mb-0">
                Detail Pengguna
            </h3>
        </div>

        <hr class="m-0">

        <div class="card-body px-4 py-4">

            <div class="row">

                {{-- ================= PROFILE (KIRI) ================= --}}
                <div class="col-lg-5">

                    <div class="d-flex">

                        {{-- Avatar --}}
                        <img src="{{ asset('img/avatar.jpg') }}"
                             width="100"
                             height="100"
                             class="rounded-circle"
                             style="object-fit:cover; background:#B7E4C7;">

                        <div class="ml-3">

                            <h4 class="font-weight-bold mb-2">
                                {{ $user->name }}
                            </h4>

                            <span class="badge px-3 py-1"
                                style="background:#D8F5DD;color:#0B7A33; font-weight:500; border-radius:6px;">
                                {{ ucfirst($user->status) }}
                            </span>

                            <div class="mt-3">
                                <small class="text-muted d-block">
                                    Username
                                </small>
                                <span>{{ $user->username }}</span>
                            </div>

                            <div class="mt-2">
                                <small class="text-muted d-block">
                                    No. HP
                                </small>
                                <span>{{ $user->no_hp }}</span>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- ================= INFO BOX (KANAN) ================= --}}
                <div class="col-lg-7">

                    <div class="border rounded p-4">

                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted" width="35%">Email</td>
                                    <td class="font-weight-bold">{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Departemen</td>
                                    <td class="font-weight-bold">{{ $user->department }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Jabatan</td>
                                    <td class="font-weight-bold">{{ $user->jabatan }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Role</td>
                                    <td class="font-weight-bold">
                                        {{ ucwords(str_replace('_', ' ', $user->role)) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Status</td>
                                    <td class="font-weight-bold">
                                        {{ ucfirst($user->status) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>

                </div>

            </div>

            {{-- ================= INFORMASI PENGGUNA ================= --}}
            <div class="border rounded mt-4">

                <div class="border-bottom px-4 py-3">
                    <h5 class="font-weight-bold mb-0">
                        Informasi Pengguna
                    </h5>
                </div>

                <div class="p-4">

                    <div class="row">

                        {{-- Kolom Kiri --}}
                        <div class="col-md-6">

                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td class="text-muted" width="45%">Nama Lengkap</td>
                                        <td class="font-weight-bold">{{ $user->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Email</td>
                                        <td class="font-weight-bold">{{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">No. Hp</td>
                                        <td class="font-weight-bold">{{ $user->no_hp }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Departemen</td>
                                        <td class="font-weight-bold">{{ $user->department }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Jabatan</td>
                                        <td class="font-weight-bold">{{ $user->jabatan }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Role</td>
                                        <td class="font-weight-bold">
                                            {{ ucwords(str_replace('_', ' ', $user->role)) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="col-md-6">

                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td class="text-muted" width="45%">Username</td>
                                        <td class="font-weight-bold">{{ $user->username }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">No. Hp</td>
                                        <td class="font-weight-bold">{{ $user->no_hp }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Status</td>
                                        <td>
                                            <span class="badge px-3 py-1"
                                                style="background:#D8F5DD;color:#0B7A33; font-weight:500; border-radius:6px;">
                                                {{ ucfirst($user->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted align-top">Password Sementara</td>
                                        <td class="font-weight-bold">********</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="pt-0">
                                            <small class="text-muted">
                                                Password sementara akan digunakan saat pengguna pertama kali login.
                                            </small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Aksi --}}
            <div class="d-flex justify-content-end mt-4">

                <a href="{{ route('pengguna.index') }}"
                    class="btn btn-outline-secondary mr-2">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Kembali
                </a>

                <a href="{{ route('pengguna.edit', $user->id) }}"
                    class="btn"
                    style="background:#1976D2; color:#fff;">
                    <i class="fas fa-edit mr-1"></i>
                    Edit Pengguna
                </a>

            </div>

        </div>

    </div>

</div>

@endsection