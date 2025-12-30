@extends('layouts.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Pilih Paket Gym</h5>
                </div>
                <div class="card-body">

                    @if($activePaket)
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle"></i> Paket Aktif Anda</h5>
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <strong>{{ $activePaket->paketGym->nama_paket }}</strong><br>
                                Berlaku: {{ date('d/m/Y', strtotime($activePaket->tanggal_mulai)) }} - {{ date('d/m/Y', strtotime($activePaket->tanggal_selesai)) }}<br>
                                <span class="badge bg-success">{{ floor((strtotime($activePaket->tanggal_selesai) - time()) / (60 * 60 * 24)) }} hari tersisa</span>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row">
                        @forelse($pakets as $paket)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm border-0 hover-card">
                                @if($paket->gambar)
                                <img src="{{ asset('storage/' . $paket->gambar) }}" class="card-img-top" alt="{{ $paket->nama_paket }}" style="height: 200px; object-fit: cover;">
                                @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $paket->nama_paket }}</h5>
                                    <p class="card-text text-muted">{{ Str::limit($paket->deskripsi, 80) }}</p>
                                    <div class="mb-3">
                                        <h4 class="text-primary mb-0">Rp {{ number_format($paket->harga, 0, ',', '.') }}</h4>
                                        <small class="text-muted"><i class="fas fa-clock"></i> {{ $paket->durasi }}</small>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#paketModal{{ $paket->id }}">
                                        <i class="fas fa-info-circle"></i> Lihat Detail
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Detail Paket -->
                        <div class="modal fade" id="paketModal{{ $paket->id }}" tabindex="-1" aria-labelledby="paketModalLabel{{ $paket->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title" id="paketModalLabel{{ $paket->id }}">
                                            <i class="fas fa-box"></i> {{ $paket->nama_paket }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        @if($paket->gambar)
                                        <div class="text-center mb-4">
                                            <img src="{{ asset('storage/' . $paket->gambar) }}" class="img-fluid rounded" alt="{{ $paket->nama_paket }}" style="max-height: 400px; object-fit: cover;">
                                        </div>
                                        @endif

                                        <div class="mb-4">
                                            <h6 class="text-muted mb-2">Harga & Durasi</h6>
                                            <h3 class="text-primary mb-0">Rp {{ number_format($paket->harga, 0, ',', '.') }}</h3>
                                            <p class="text-muted"><i class="fas fa-clock"></i> {{ $paket->durasi }}</p>
                                        </div>

                                        <div class="mb-4">
                                            <h6 class="text-muted mb-2">Deskripsi</h6>
                                            <p>{{ $paket->deskripsi }}</p>
                                        </div>

                                        @if(isset($jadwals[$paket->id]) && $jadwals[$paket->id]->count() > 0)
                                        <div class="mb-4">
                                            <h6 class="text-muted mb-3"><i class="fas fa-calendar-alt"></i> Jadwal Kelas</h6>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Hari</th>
                                                            <th>Waktu</th>
                                                            <th>Instruktur</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($jadwals[$paket->id] as $jadwal)
                                                        <tr>
                                                            <td><span class="badge bg-info">{{ $jadwal->hari }}</span></td>
                                                            <td>{{ date('H:i', strtotime($jadwal->jam_mulai)) }} - {{ date('H:i', strtotime($jadwal->jam_selesai)) }}</td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    @if($jadwal->instruktur->foto)
                                                                    <img src="{{ asset('storage/' . $jadwal->instruktur->foto) }}"
                                                                         alt="{{ $jadwal->instruktur->nama_instruktur }}"
                                                                         class="rounded-circle me-2"
                                                                         style="width: 30px; height: 30px; object-fit: cover;">
                                                                    @endif
                                                                    <span>{{ $jadwal->instruktur->nama_instruktur }}</span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        @else
                                        <div class="alert alert-info mb-4">
                                            <i class="fas fa-info-circle"></i> Jadwal untuk paket ini akan segera tersedia.
                                        </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            <i class="fas fa-times"></i> Tutup
                                        </button>
                                        @if($activePaket)
                                        <button type="button" class="btn btn-primary" disabled>
                                            <i class="fas fa-check"></i> Sudah Berlangganan
                                        </button>
                                        @else
                                        <form action="{{ route('user.paket.subscribe', $paket->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-shopping-cart"></i> Pilih Paket Ini
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> Belum ada paket tersedia.
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: all 0.3s ease;
    cursor: pointer;
}
.hover-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.2) !important;
}
</style>
@endsection
