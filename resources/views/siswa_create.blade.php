@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Tambah Data Siswa</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('siswa.index') }}" class="text-decoration-none">Data Siswa</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="max-width: 700px;">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Form Input Siswa Baru</h5>
    </div>
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        <div class="card-body p-4">
            <div class="mb-3">
                <label for="nis" class="form-label fw-semibold">NIS</label>
                <input type="text" name="nis" id="nis" class="form-control @error('nis') is-invalid @enderror"
                    value="{{ old('nis') }}" placeholder="Contoh: 2026001" required>
                @error('nis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama') }}" placeholder="Masukkan nama lengkap siswa" required>
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="kelas" class="form-label fw-semibold">Kelas</label>
                <select name="kelas" id="kelas" class="form-select @error('kelas') is-invalid @enderror" required>
                    <option value="">-- Pilih Kelas --</option>
                    <option value="X" {{ old('kelas') == 'X' ? 'selected' : '' }}>X (Sepuluh)</option>
                    <option value="XI" {{ old('kelas') == 'XI' ? 'selected' : '' }}>XI (Sebelas)</option>
                    <option value="XII" {{ old('kelas') == 'XII' ? 'selected' : '' }}>XII (Dua Belas)</option>
                </select>
                @error('kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jurusan" class="form-label fw-semibold">Jurusan</label>
                <select name="jurusan" id="jurusan" class="form-select @error('jurusan') is-invalid @enderror" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="RPL (Rekayasa Perangkat Lunak)" {{ old('jurusan') == 'RPL (Rekayasa Perangkat Lunak)' ? 'selected' : '' }}>RPL (Rekayasa Perangkat Lunak)</option>
                    <option value="TKJ (Teknik Komputer & Jaringan)" {{ old('jurusan') == 'TKJ (Teknik Komputer & Jaringan)' ? 'selected' : '' }}>TKJ (Teknik Komputer & Jaringan)</option>
                    <option value="DKV (Desain Komunikasi Visual)" {{ old('jurusan') == 'DKV (Desain Komunikasi Visual)' ? 'selected' : '' }}>DKV (Desain Komunikasi Visual)</option>
                    <option value="AK (Accounting)" {{ old('jurusan') == 'AK (Accounting)' ? 'selected' : '' }}>AK (Accounting)</option>
                </select>
                @error('jurusan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="card-footer bg-white py-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Data
            </button>
            <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection