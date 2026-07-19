<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

    <div class="card shadow" style="width:400px;">
        <div class="card-body">

            <h3 class="text-center mb-4">Lupa Password</h3>

            <form action="" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           class="form-control"
                           name="email"
                           placeholder="Masukkan email Anda">
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Kirim Link Reset Password
                </button>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="text-decoration-none">
                        Kembali ke Login
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>