@extends('layouts.main')

@section('title', 'Export & Cetak Data')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="h3 mb-0 text-gray-800">Export & Cetak Data</h1>
        <p class="text-muted">Export data ke format CSV atau cetak laporan</p>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <!-- Export Members -->
        <div class="col-lg-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Data Member
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Export & Cetak</div>
                            <p class="text-muted small mt-2 mb-3">
                                Export data member dalam format Excel atau cetak laporan member
                            </p>
                            <a href="{{ route('admin.export.members') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                            <a href="{{ route('admin.print.members') }}" target="_blank" class="btn btn-info btn-sm">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Instrukturs -->
        <div class="col-lg-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Data Instruktur
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Export & Cetak</div>
                            <p class="text-muted small mt-2 mb-3">
                                Export data instruktur dalam format Excel atau cetak laporan instruktur
                            </p>
                            <a href="{{ route('admin.export.instrukturs') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                            <a href="{{ route('admin.print.instrukturs') }}" target="_blank" class="btn btn-info btn-sm">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Jadwals -->
        <div class="col-lg-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Data Jadwal Gym
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Export & Cetak</div>
                            <p class="text-muted small mt-2 mb-3">
                                Export data jadwal gym dalam format Excel atau cetak laporan jadwal
                            </p>
                            <a href="{{ route('admin.export.jadwals') }}" class="btn btn-info btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                            <a href="{{ route('admin.print.jadwals') }}" target="_blank" class="btn btn-info btn-sm">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Paket Gyms -->
        <div class="col-lg-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Data Paket Gym
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Export & Cetak</div>
                            <p class="text-muted small mt-2 mb-3">
                                Export data paket gym dalam format Excel atau cetak laporan paket
                            </p>
                            <a href="{{ route('admin.export.paket-gyms') }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                            <a href="{{ route('admin.print.paket-gyms') }}" target="_blank" class="btn btn-info btn-sm">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-info-circle"></i> Informasi
            </h6>
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li>File Excel dapat dibuka menggunakan Microsoft Excel atau Google Sheets</li>
                <li>File Excel sudah terformat dengan baik termasuk header berwarna dan lebar kolom otomatis</li>
                <li>Cetak laporan akan otomatis membuka dialog print browser</li>
                <li>Nama file export akan otomatis menyertakan tanggal dan waktu export</li>
            </ul>
        </div>
    </div>
</div>
@endsection
