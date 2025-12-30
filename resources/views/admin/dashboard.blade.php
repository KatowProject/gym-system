@extends('layouts.main')


@section('content')
    <!-- Content Area -->
    <div class="content-area">
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ number_format($totalMembers) }}</h3>
                    <p>Total Member</p>
                </div>
                <div class="stat-icon blue">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ number_format($activeMembersCount) }}</h3>
                    <p>Member Aktif</p>
                </div>
                <div class="stat-icon orange">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Rp {{ number_format($totalRevenue / 1000000, 1) }}M</h3>
                    <p>Pendapatan Bulan Ini</p>
                </div>
                <div class="stat-icon green">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $totalJadwal }}</h3>
                    <p>Total Jadwal</p>
                </div>
                <div class="stat-icon purple">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>

        <!-- Recent Members Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-users"></i> Member Terbaru</span>
                <a href="{{ route('admin.members.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body">
                @if($recentMembers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Member</th>
                                <th>Nama</th>
                                <th>Paket Aktif</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentMembers as $member)
                            <tr>
                                <td><span class="badge bg-primary">{{ $member->no_member }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($member->foto)
                                            <img src="{{ asset('storage/' . $member->foto) }}"
                                                 alt="{{ $member->nama }}"
                                                 class="rounded-circle me-2"
                                                 style="width: 35px; height: 35px; object-fit: cover;">
                                        @else
                                            <div class="user-avatar me-2" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                                {{ strtoupper(substr($member->nama, 0, 2)) }}
                                            </div>
                                        @endif
                                        {{ $member->nama }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $activePaket = $member->pakets->first();
                                    @endphp
                                    @if($activePaket)
                                        <span class="badge bg-success">{{ $activePaket->nama_paket }}</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Ada</span>
                                    @endif
                                </td>
                                <td>{{ $member->created_at->format('d M Y') }}</td>
                                <td>
                                    @if($activePaket)
                                        <span class="badge active">Aktif</span>
                                    @else
                                        <span class="badge inactive">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-sm btn-secondary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada member terdaftar</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Upcoming Classes -->
        <div class="row mt-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-calendar-day"></i> Jadwal Kelas Hari Ini
                    </div>
                    <div class="card-body">
                        @if($jadwalHariIni->count() > 0)
                        <div class="list-group">
                            @foreach($jadwalHariIni as $jadwal)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $jadwal->hari }}</strong>
                                    <small class="d-block text-muted">
                                        {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} -
                                        {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                        @if($jadwal->instruktur)
                                            | Trainer: {{ $jadwal->instruktur->nama_instruktur }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada jadwal untuk hari ini</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-info-circle"></i> Informasi Sistem
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <div class="list-group-item">
                                <i class="fas fa-users text-primary"></i>
                                <strong>{{ $totalMembers }}</strong> member terdaftar di sistem
                            </div>
                            <div class="list-group-item">
                                <i class="fas fa-user-check text-success"></i>
                                <strong>{{ $activeMembersCount }}</strong> member memiliki paket aktif
                            </div>
                            <div class="list-group-item">
                                <i class="fas fa-calendar text-info"></i>
                                <strong>{{ $totalJadwal }}</strong> jadwal telah dibuat
                            </div>
                            <div class="list-group-item">
                                <i class="fas fa-money-bill-wave text-success"></i>
                                Pendapatan bulan ini: <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
