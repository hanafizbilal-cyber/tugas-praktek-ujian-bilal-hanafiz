@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Data Siswa</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Siswa</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card card-modern p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-bold mb-0">Daftar Siswa SMK CIT</h6>
        
        <div class="d-flex flex-wrap gap-2">
            <!-- Form Pencarian (Bisa dipakai Admin & User) -->
            <form action="{{ route('siswa.index') }}" method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" 
                        placeholder="Cari NIS / Nama / Kelas..." value="{{ $search ?? '' }}">
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(!empty($search))
                        <a href="{{ route('siswa.index') }}" class="btn btn-outline-danger" title="Reset">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Tombol Khusus Admin -->
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('siswa.cetak') }}" target="_blank" class="btn btn-success btn-sm rounded-3">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </a>

                <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm rounded-3">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Siswa
                </a>
            @endif
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted small">
                <tr>
                    <th>NO</th>
                    <th>NIS</th>
                    <th>NAMA LENGKAP</th>
                    <th>KELAS</th>
                    <th>JURUSAN</th>
                    @if(Auth::user()->role === 'admin')
                        <th class="text-center">AKSI</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($siswas as $index => $siswa)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $siswa->nis }}</td>
                        <td>{{ $siswa->nama }}</td>
                        <td><span class="badge bg-primary-subtle text-primary rounded-pill px-3">{{ $siswa->kelas }}</span></td>
                        <td>{{ $siswa->jurusan }}</td>
                        @if(Auth::user()->role === 'admin')
                            <td class="text-center">
                                <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning btn-sm rounded-3">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data siswa {{ $siswa->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm rounded-3">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ Auth::user()->role === 'admin' ? 6 : 5 }}" class="text-center text-muted py-5">
                            Belum ada data siswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection