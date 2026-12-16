@extends('layouts.main')

@section('content')
<!-- Baris 1: 3 Kartu Statistik Utama -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-modern p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small fw-semibold">Total Siswa</span>
                    <h2 class="fw-bold my-2">{{ $totalSiswa }}</h2>
                    <span class="text-success small fw-medium">
                        <i class="bi bi-graph-up-arrow"></i> Data aktif di sistem
                    </span>
                </div>
                <div class="icon-box-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-modern p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small fw-semibold">Kompetensi Keahlian</span>
                    <h2 class="fw-bold my-2">4 Jurusan</h2>
                    <span class="text-primary small fw-medium">
                        RPL, TKJ, DKV, dan Accounting
                    </span>
                </div>
                <div class="icon-box-blue">
                    <i class="bi bi-laptop"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-modern p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small fw-semibold">Tahun Ajaran</span>
                    <h2 class="fw-bold my-2">2026/2027</h2>
                    <span class="text-success small fw-medium">
                        <i class="bi bi-check-circle"></i> Semester Ganjil
                    </span>
                </div>
                <div class="icon-box-blue">
                    <i class="bi bi-bar-chart-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Baris 2: Kartu Mini + Grafik Aktivitas -->
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="row g-3 h-100">
            <div class="col-6">
                <div class="card card-modern p-3 h-100 d-flex flex-column justify-content-center">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-info-subtle text-info p-2 rounded-3"><i class="bi bi-person-check fs-5"></i></span>
                        <h4 class="fw-bold mb-0">95%</h4>
                    </div>
                    <span class="text-muted small">Kehadiran Siswa</span>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-modern p-3 h-100 d-flex flex-column justify-content-center">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-primary-subtle text-primary p-2 rounded-3"><i class="bi bi-journal-check fs-5"></i></span>
                        <h4 class="fw-bold mb-0">12</h4>
                    </div>
                    <span class="text-muted small">Rombongan Belajar</span>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-modern p-3 h-100 d-flex flex-column justify-content-center">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-warning-subtle text-warning p-2 rounded-3"><i class="bi bi-award fs-5"></i></span>
                        <h4 class="fw-bold mb-0">88%</h4>
                    </div>
                    <span class="text-muted small">Kelulusan Praktik</span>
                </div>
            </div>
            <div class="col-6">
                <div class="card card-modern p-3 h-100 d-flex flex-column justify-content-center">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-danger-subtle text-danger p-2 rounded-3"><i class="bi bi-star fs-5"></i></span>
                        <h4 class="fw-bold mb-0">A</h4>
                    </div>
                    <span class="text-muted small">Akreditasi Sekolah</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-modern p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Statistik Keaktifan Akademik</h6>
                <span class="badge bg-light text-secondary border">Bulanan</span>
            </div>
            <div style="height: 190px;">
                <canvas id="activityChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Baris 3: Tabel Siswa Terbaru -->
<div class="card card-modern p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-bold mb-0">Siswa Terbaru</h6>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('siswa.create') }}" class="btn btn-outline-primary btn-sm rounded-3">
                <i class="bi bi-person-plus me-1"></i> Add Student
            </a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted small">
                <tr>
                    <th>NIS</th>
                    <th>NAMA LENGKAP</th>
                    <th>KELAS</th>
                    <th>JURUSAN</th>
                    <th>STATUS</th>
                    @if(Auth::user()->role === 'admin')
                        <th class="text-end">AKSI</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($siswas as $siswa)
                    <tr>
                        <td class="fw-semibold">{{ $siswa->nis }}</td>
                        <td>{{ $siswa->nama }}</td>
                        <td>{{ $siswa->kelas }}</td>
                        <td>{{ $siswa->jurusan }}</td>
                        <td><span class="badge bg-success rounded-pill px-3">Active</span></td>
                        @if(Auth::user()->role === 'admin')
                            <td class="text-end">
                                <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-sm btn-light text-secondary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ Auth::user()->role === 'admin' ? 6 : 5 }}" class="text-center text-muted py-4">Belum ada data siswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('activityChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'],
            datasets: [{
                label: 'Keaktifan (%)',
                data: [62, 55, 78, 65, 88, 72, 92],
                borderColor: '#facc15',
                backgroundColor: 'rgba(250, 204, 21, 0.15)',
                borderWidth: 3,
                tension: 0.45,
                fill: true,
                pointRadius: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { min: 0, max: 100, ticks: { stepSize: 25 } }
            }
        }
    });
</script>
@endpush