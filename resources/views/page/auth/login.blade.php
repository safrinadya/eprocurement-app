<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Halaman Masuk</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5 d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow" style="width: 400px; height: 400px;">
            <div class="card-body">

                <h2 class="card-title text-center mb-4">Login Ke Sistem</h2>

                <form action="" method="POST">

                <div class="row">
                    <!-- Role -->

                    <div class="col-md-12 mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                            placeholder="Masukkan username">
                    </div>
            
                    <!-- No HP -->
                    <div class="col-md-12 mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Masukkan password">
                    </div>

                    <div class="text-end mb-3">
                    <a href="/forgot-password" class="text-decoration-none">
                            Lupa Password?
                    </a>
                    </div>

                    <!-- Tombol -->
                    <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary w-100">
                        Login
                    </button>

                    <!-- Belum memiliki akun -->
                    <div class="col-12 text-center mt-3">
                    <span>Belum memiliki akun?</span>
                        <a href="/register" class="text-decoration-none fw-semibold">
                            Daftar
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

</body>

</html>