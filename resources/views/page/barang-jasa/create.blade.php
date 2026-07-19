@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Alert Error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('item.store') }}" method="POST">
        @csrf

        {{-- Tipe dikirim tersembunyi, ditentukan dari query string ?tipe=barang / ?tipe=jasa --}}
            <input type="hidden"
                   name="jenis_item"
                   value="{{ $tipe }}">

        <div class="card shadow-sm border-0" style="border-radius:16px;">

            {{-- Header --}}
            <div class="card-header bg-white border-0 pt-4 px-4">

                <h3 class="font-weight-bold mb-0">
                    Tambah {{ $tipe == 'barang' ? 'Barang' : 'Jasa' }}
                </h3>

            </div>

            {{-- Body --}}
            <div class="card-body px-4">

                {{-- Kode --}}
                <div class="form-group">

                    <label class="font-weight-bold">
                        Kode {{ $tipe == 'barang' ? 'Barang' : 'Jasa' }}
                    </label>

                    <input
                        type="text"
                        name="kode_item"
                        class="form-control @error('kode') is-invalid @enderror"
                        value="{{ old('kode_item') }}"
                        placeholder="Contoh : {{ $tipe == 'barang' ? 'BRG-005' : 'JSA-005' }}">

                    @error('kode')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Nama --}}
                <div class="form-group">

                    <label class="font-weight-bold">
                        Nama {{ $tipe == 'barang' ? 'Barang' : 'Jasa' }}
                    </label>

                    <input
                        type="text"
                        name="nama_item"
                        class="form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama_item') }}"
                        placeholder="Masukkan nama {{ $tipe == 'barang' ? 'barang' : 'jasa' }}">

                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Kategori --}}
                <div class="form-group">

                    <label class="font-weight-bold">
                        Kategori
                    </label>

                    <select
                        name="kategori"
                        class="form-control @error('kategori') is-invalid @enderror">

                        <option value="">Pilih kategori</option>

                        @if($tipe == 'barang')
                            <option value="perpipaan" {{ old('kategori') == 'perpipaan' ? 'selected' : '' }}>Perpipaan</option>
                            <option value="meteran" {{ old('kategori') == 'meteran' ? 'selected' : '' }}>Meteran Air</option>
                            <option value="komputer" {{ old('kategori') == 'komputer' ? 'selected' : '' }}>IT</option>
                            <option value="atk" {{ old('kategori') == 'atk' ? 'selected' : '' }}>ATK</option>
                        @else
                            <option value="konsultasi" {{ old('kategori') == 'konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                            <option value="perawatan" {{ old('kategori') == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                            <option value="instalasi" {{ old('kategori') == 'instalasi' ? 'selected' : '' }}>Instalasi</option>
                        @endif

                    </select>

                    @error('kategori')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Satuan --}}
                <div class="form-group">

                    <label class="font-weight-bold">
                        Satuan
                    </label>

                    <select
                        name="satuan"
                        class="form-control @error('satuan') is-invalid @enderror">

                        <option value="">Pilih satuan</option>

                        @if($tipe == 'barang')
                            <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                            <option value="unit" {{ old('satuan') == 'unit' ? 'selected' : '' }}>Unit</option>
                            <option value="meter" {{ old('satuan') == 'meter' ? 'selected' : '' }}>Meter</option>
                            <option value="batang" {{ old('satuan') == 'batang' ? 'selected' : '' }}>Batang</option>
                            <option value="rim" {{ old('satuan') == 'rim' ? 'selected' : '' }}>Rim</option>
                            <option value="botol" {{ old('satuan') == 'botol' ? 'selected' : '' }}>Botol</option>
                        @else
                            <option value="paket" {{ old('satuan') == 'paket' ? 'selected' : '' }}>Paket</option>
                            <option value="jam" {{ old('satuan') == 'jam' ? 'selected' : '' }}>Jam</option>
                            <option value="hari" {{ old('satuan') == 'hari' ? 'selected' : '' }}>Hari</option>
                        @endif

                    </select>

                    @error('satuan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                @if($tipe == 'barang')

                    {{-- Stok — hanya untuk Barang --}}
                    <div class="form-group">

                        <label class="font-weight-bold">
                            Stok
                        </label>

                        <input
                            type="number"
                            name="stok"
                            min="0"
                            class="form-control @error('stok') is-invalid @enderror"
                            value="{{ old('stok', 0) }}"
                            placeholder="0">

                        @error('stok')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                @else

                    {{-- Estimasi Harga — hanya untuk Jasa --}}
                    <div class="form-group">

                        <label class="font-weight-bold">
                            Estimasi Harga
                        </label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input
                                type="number"
                                name="estimasi_harga"
                                min="0"
                                class="form-control @error('estimasi_harga') is-invalid @enderror"
                                value="{{ old('estimasi_harga') }}"
                                placeholder="Masukkan estimasi harga">
                        </div>

                        @error('estimasi_harga')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                @endif

                {{-- Deskripsi --}}
                <div class="form-group">

                    <label class="font-weight-bold">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        rows="3"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Masukkan deskripsi {{ $tipe == 'barang' ? 'barang' : 'jasa' }}">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Status --}}
                <div class="form-group mb-0">

                    <label class="font-weight-bold">
                        Status
                    </label>

                    <select
                        name="status"
                        class="form-control @error('status') is-invalid @enderror">

                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                    @error('status')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>

            {{-- Footer --}}
            <div class="card-footer bg-white text-right">

                
                    href="{{ route('item.index') }}"
                    class="btn btn-outline-secondary">

                    Batal

                </a>

                <button
                    type="submit"
                    class="btn"
                    style="background:#1976D2; color:#fff;">

                    <i class="fas fa-save mr-1"></i>
                    Simpan

                </button>

            </div>

        </div>

    </form>

</div>

@endsection