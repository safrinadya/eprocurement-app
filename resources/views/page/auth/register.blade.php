<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Halaman Pendaftaran</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5 d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow" style="max-width:1200px; width:100%;">
            <div class="card-body">

                <h2 class="card-title text-center mb-4">Registrasi Akun</h2>

            <form action="{{ route('register') }}"
                    method="POST"
                    enctype="multipart/form-data">

                @csrf

                <div class="row">
                    <!-- Role -->

                    <div class="col-md-6 mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role">
                            <option selected disabled>Pilih Role</option>
                            <option value="1">Vendor</option>
                        </select>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="col-md-6 mb-3">
                        <label for="namaLengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="namaLengkap" name="namaLengkap"
                            placeholder="Masukkan nama lengkap">
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="Masukkan email">
                    </div>

                    <!-- No HP -->
                    <div class="col-md-6 mb-3">
                        <label for="no_hp" class="form-label">No HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp"
                            placeholder="Masukkan nomor HP">
                    </div>

                    <!-- Instansi -->
                    <div class="col-md-6 mb-3">
                        <label for="instansi_perusahaan" class="form-label">Instansi / Perusahaan</label>
                        <input type="text" class="form-control" id="instansi_perusahaan"
                            name="instansi_perusahaan"
                            placeholder="Masukkan instansi atau perusahaan">
                    </div>

                    <div class="col-12 mb-3">

                        <label class="form-label">
                            Alamat Perusahaan
                        </label>
                    <textarea
                        class="form-control"
                        name="address"
                        rows="3"
                        placeholder="Masukkan alamat perusahaan"></textarea>
                    </div>

                    <!-- NPWP -->
                    <div class="col-md-6 mb-3">
                        <label for="npwp" class="form-label">NPWP</label>
                        <input type="text" class="form-control" id="npwp" name="npwp"
                            placeholder="Masukkan NPWP">
                    </div>

                    <!-- Dokumen Pendukung -->
                    <div class="col-12 mt-3 mb-2">
                        <h5 class="fw-bold">
                            Dokumen Pendukung
                        </h5>
                        <hr>
                    </div>

                    <!-- Upload KTP -->
                    <div class="col-md-6 mb-3">
                       <label for="ktp_file" class="form-label">
                           KTP Penanggung Jawab
                       </label>

                    <input
                        type="file"
                        class="form-control"
                        id="ktp_file"
                        name="ktp_file"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required>

                    <small class="text-muted">
                        Format: PDF, JPG, PNG (Maks. 2 MB)
                    </small>
                    </div>

                    <!-- Upload NPWP -->
                    <div class="col-md-6 mb-3">
                        <label for="npwp_file" class="form-label">
                            Dokumen NPWP
                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="npwp_file"
                            name="npwp_file"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required>

                        <small class="text-muted">
                            Format: PDF, JPG, PNG (Maks. 2 MB)
                       </small>
                    </div>

                    <!-- Upload NIB -->
                    <div class="col-md-6 mb-3">
                        <label for="nib_file" class="form-label">
                            NIB / SIUP
                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="nib_file"
                            name="nib_file"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required>

                       <small class="text-muted">
                            Format: PDF, JPG, PNG (Maks. 2 MB)
                       </small>
                    </div>

                    <!-- Upload Akta -->
                    <div class="col-md-6 mb-3">
                       <label for="akta_file" class="form-label">
                           Akta Perusahaan
                       </label>

                   <input
                        type="file"
                        class="form-control"
                        id="akta_file"
                        name="akta_file"
                        accept=".pdf,.jpg,.jpeg,.png">

                        <small class="text-muted">
                            Format: PDF, JPG, PNG (Opsional)
                        </small>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Masukkan password">
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="col-md-6 mb-4">
                        <label for="konfirmasiPassword" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="konfirmasiPassword"
                            name="konfirmasiPassword"
                            placeholder="Ulangi password">
                    </div>
                    
                <div class="col-12 mb-3">
                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="agreeTerms"
                            name="agree_terms"
                            required>

                        <label class="form-check-label" for="agreeTerms">
                            Saya menyetujui
                            <a href="#" class="text-decoration-none">
                                Syarat &amp; Ketentuan
                            </a>
                            dan
                            <a href="#" class="text-decoration-none">
                                Kebijakan Privasi
                            </a>
                        </label>
                    </div>
                </div>
                    <!-- Tombol -->
                    <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary w-100">
                        Daftar Sekarang
                    </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</body>

</html>