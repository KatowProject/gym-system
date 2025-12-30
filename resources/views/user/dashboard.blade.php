@extends('layouts.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="mb-0">Selamat Datang, {{ $user->name }}!</h4>
                    <p class="text-muted mb-0">Nomor Member: <strong>{{ $member->no_member }}</strong></p>
                </div>
            </div>
        </div>
    </div>

    @if($activePaket)
    <div class="alert alert-success">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="mb-1"><i class="fas fa-check-circle"></i> Paket Aktif</h5>
                <p class="mb-0">{{ $activePaket->paketGym->nama_paket }} - Berlaku hingga {{ date('d/m/Y', strtotime($activePaket->tanggal_selesai)) }}</p>
            </div>
            <div class="col-md-4 text-end">
                <span class="badge bg-success fs-6">{{ floor((strtotime($activePaket->tanggal_selesai) - time()) / (60 * 60 * 24)) }} hari tersisa</span>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-warning">
        <h5 class="mb-1"><i class="fas fa-exclamation-triangle"></i> Tidak Ada Paket Aktif</h5>
        <p class="mb-2">Anda belum memiliki paket membership aktif.</p>
        <a href="{{ route('user.paket.index') }}" class="btn btn-warning btn-sm">
            <i class="fas fa-shopping-cart"></i> Pilih Paket Sekarang
        </a>
    </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-box fa-3x text-primary"></i>
                    </div>
                    <h3 class="mb-1">{{ $totalPaket }}</h3>
                    <p class="text-muted mb-0">Paket Tersedia</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-calendar-alt fa-3x text-success"></i>
                    </div>
                    <h3 class="mb-1">{{ $totalJadwal }}</h3>
                    <p class="text-muted mb-0">Jadwal Kelas</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-user-tie fa-3x text-warning"></i>
                    </div>
                    <h3 class="mb-1">{{ $totalInstruktur }}</h3>
                    <p class="text-muted mb-0">Instruktur</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-3">
            <a href="{{ route('user.profile.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 hover-card">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-user-edit fa-2x text-info mb-3"></i>
                        <h6 class="mb-0">Kelola Data Diri</h6>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('user.paket.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 hover-card">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-shopping-bag fa-2x text-primary mb-3"></i>
                        <h6 class="mb-0">Pilih Paket Gym</h6>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('user.jadwal') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 hover-card">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-calendar fa-2x text-success mb-3"></i>
                        <h6 class="mb-0">Lihat Jadwal Gym</h6>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('user.instruktur') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 hover-card">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-users fa-2x text-warning mb-3"></i>
                        <h6 class="mb-0">Lihat Instruktur</h6>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: all 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15) !important;
}
</style>
@endsection
