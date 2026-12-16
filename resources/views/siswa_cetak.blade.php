<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Siswa - SMK CIT</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
        }
        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container mt-4">
        <div class="mb-3 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF</button>
            <button onclick="window.close(); window.location.href='{{ route('siswa.index') }}';" class="btn btn-secondary btn-sm">Kembali</button>
        </div>

        <div class="text-center kop-surat">
            <h3 class="fw-bold mb-0">SMK CIT</h3>
            <p class="mb-0">Sistem Informasi Akademik & Manajemen Data Siswa</p>
            <small>Jl. Pendidikan No. 123, Indonesia | Email: info@smkcit.sch.id</small>
        </div>

        <h5 class="text-center fw-bold mb-3">LAPORAN DATA SISWA</h5>

        <table class="table table-bordered border-dark table-sm">
            <thead class="table-light border-dark">
                <tr class="text-center">
                    <th style="width: 5%">No</th>
                    <th style="width: 15%">NIS</th>
                    <th style="width: 35%">Nama Lengkap</th>
                    <th style="width: 10%">Kelas</th>
                    <th style="width: 35%">Jurusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($siswas as $index => $siswa)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">{{ $siswa->nis }}</td>
                        <td>{{ $siswa->nama }}</td>
                        <td class="text-center">{{ $siswa->kelas }}</td>
                        <td>{{ $siswa->jurusan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data siswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p class="mb-5">Jakarta, {{ date('d F Y') }}<br>Kepala Sekolah SMK CIT,</p>
                <br>
                <p class="fw-bold text-decoration-underline mb-0">_______________________</p>
                <small>NIP. 19800101 200501 1 001</small>
            </div>
        </div>
    </div>
</body>
</html>