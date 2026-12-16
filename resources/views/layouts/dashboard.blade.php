@extends('layouts.main')

@section('content')

<div class="app-content">
    <div class="container-fluid">

        <h3 class="mb-4 fw-bold">Dashboard</h3>

        <div class="row">

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                    <div class="inner">
                        <h3>120</h3>
                        <p>Total Siswa</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-success">
                    <div class="inner">
                        <h3>12</h3>
                        <p>Total Kelas</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-warning">
                    <div class="inner">
                        <h3>95%</h3>
                        <p>Kehadiran</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-danger">
                    <div class="inner">
                        <h3>3</h3>
                        <p>Prestasi</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection