<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMK CIT | Sistem Informasi Data Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fe;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #eef2f6;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1rem;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
            text-decoration: none;
            padding: 0 0.75rem 1.75rem;
        }
        .sidebar .nav-link {
            color: #64748b;
            font-weight: 500;
            font-size: 0.92rem;
            padding: 0.7rem 1rem;
            border-radius: 0.65rem;
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            background-color: #f1f5f9;
            color: #2563eb;
        }
        .sidebar .nav-link.active {
            background-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }
        .main-wrapper {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #eef2f6;
            padding: 0.85rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .pill-btn {
            border-radius: 50rem;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.45rem 1.1rem;
        }
        .card-modern {
            background: #ffffff;
            border: none;
            border-radius: 1rem;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
        }
        .icon-box-blue {
            width: 44px;
            height: 44px;
            border-radius: 0.75rem;
            background-color: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        @media (max-width: 991.98px) {
            .sidebar { position: static; width: 100%; min-height: auto; }
            .main-wrapper { margin-left: 0; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Kiri -->
    <aside class="sidebar">
        <a href="{{ url('/') }}" class="sidebar-brand">
            <span class="bg-primary text-white rounded-3 px-2 py-1 fs-6">
                <i class="bi bi-layers-fill"></i>
            </span>
            <span>SMK CIT</span>
        </a>

        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('siswa*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">
                    <i class="bi bi-people"></i> Data Siswa
                </a>
            </li>
            @if(Auth::user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('siswa.cetak') }}" target="_blank">
                        <i class="bi bi-file-earmark-bar-graph"></i> Cetak Laporan
                    </a>
                </li>
            @endif
        </ul>

        <div class="pt-3 border-top">
            <ul class="nav flex-column">
                @if(Auth::user()->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('user*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                            <i class="bi bi-gear"></i> Data User
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-danger w-100 text-start">
                            <i class="bi bi-box-arrow-left"></i> Log Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Area Konten Kanan -->
    <div class="main-wrapper">
        <!-- Topbar Atas -->
        <header class="topbar">
            <div class="d-flex flex-wrap gap-2">
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('siswa.create') }}" class="btn btn-primary pill-btn">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Siswa
                    </a>
                @endif
                <a href="{{ route('siswa.index') }}" class="btn btn-light pill-btn text-secondary">
                    <i class="bi bi-people me-1"></i> Data Siswa
                </a>
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('siswa.cetak') }}" target="_blank" class="btn btn-light pill-btn text-secondary">
                        <i class="bi bi-printer me-1"></i> Laporan
                    </a>
                @endif
            </div>

            <div class="d-flex align-items-center gap-3 ms-auto">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="lh-sm d-none d-md-block">
                        <div class="fw-bold small">
                            {{ Auth::user()->name ?? 'User' }}
                            <span class="badge {{ Auth::user()->role === 'admin' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }} ms-1">
                                {{ ucfirst(Auth::user()->role ?? 'user') }}
                            </span>
                        </div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ Auth::user()->email ?? '' }}</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Konten Utama -->
        <main class="p-4">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>