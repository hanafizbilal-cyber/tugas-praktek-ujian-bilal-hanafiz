<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SMK CIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-sm border-0 rounded-4" style="width: 100%; max-width: 400px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <i class="bi bi-mortarboard-fill text-primary fs-1"></i>
                <h4 class="fw-bold mt-2 mb-0">SMK CIT</h4>
                <small class="text-muted">Sistem Informasi Data Siswa</small>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" id="email" class="form-control" 
                        placeholder="Masukkan email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" id="password" class="form-control" 
                        placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold mb-3">Masuk</button>

                <div class="text-center small text-muted">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Daftar di sini</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>