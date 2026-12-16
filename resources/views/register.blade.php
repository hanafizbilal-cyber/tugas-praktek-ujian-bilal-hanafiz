<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun | SMK CIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 py-4">
    <div class="card shadow-sm border-0 rounded-4" style="width: 100%; max-width: 420px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <i class="bi bi-mortarboard-fill text-primary fs-1"></i>
                <h4 class="fw-bold mt-2 mb-0">Daftar Akun</h4>
                <small class="text-muted">Sistem Informasi Data Siswa SMK CIT</small>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-control" 
                        placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" id="email" class="form-control" 
                        placeholder="contoh@gmail.com" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" id="password" class="form-control" 
                        placeholder="Minimal 6 karakter" required>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" 
                        placeholder="Ulangi password" required>
                </div>

                <div class="mb-4">
                    <label for="kode_admin" class="form-label small fw-semibold">
                        Kode Rahasia Admin <span class="text-muted fw-normal">- Opsional</span>
                    </label>
                    <input type="password" name="kode_admin" id="kode_admin" class="form-control" 
                        placeholder="Isi hanya jika mendaftar sebagai Admin">
                    <div class="form-text" style="font-size: 0.75rem;">
                        Kosongkan bagian ini jika kamu mendaftar sebagai siswa.
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold mb-3">Daftar Sekarang</button>

                <div class="text-center small text-muted">
                    Sudah punya akun? <a href="{{ url('/login') }}" class="text-decoration-none fw-semibold">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>