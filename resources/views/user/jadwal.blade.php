@extends('layouts.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                Menampilkan jadwal untuk paket: <strong>{{ $activePaket->paketGym->nama_paket }}</strong>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Jadwal Kelas Gym</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped" id="jadwalTable">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="20%">Hari</th>
                                    <th width="15%">Waktu Mulai</th>
                                    <th width="15%">Waktu Selesai</th>
                                    <th width="20%">Paket</th>
                                    <th width="25%">Instruktur</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jadwals as $index => $jadwal)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="badge bg-primary">{{ $jadwal->hari }}</span></td>
                                    <td>{{ date('H:i', strtotime($jadwal->jam_mulai)) }}</td>
                                    <td>{{ date('H:i', strtotime($jadwal->jam_selesai)) }}</td>
                                    <td><strong>{{ $jadwal->paketGym->nama_paket }}</strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($jadwal->instruktur->foto)
                                            <img src="{{ asset('storage/' . $jadwal->instruktur->foto) }}"
                                                 alt="{{ $jadwal->instruktur->nama_instruktur }}"
                                                 class="rounded-circle me-2"
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                            <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            @endif
                                            <div>
                                                <strong>{{ $jadwal->instruktur->nama_instruktur }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="alert alert-warning mb-0">
                                            <i class="fas fa-exclamation-triangle"></i> Belum ada jadwal tersedia.
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#jadwalTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
        },
        "pageLength": 10,
        "order": [[1, 'asc'], [2, 'asc']]
    });
});
</script>
@endsection
