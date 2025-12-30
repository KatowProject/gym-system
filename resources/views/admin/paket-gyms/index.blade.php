@extends('layouts.main')

@section('title', 'Kelola Paket Gym')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Paket Gym</h1>
        <a href="{{ route('admin.paket-gyms.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Paket
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Filter Card -->
    <div class="card shadow mb-3">
        <div class="card-header py-2">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-filter"></i> Filter Data
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.paket-gyms.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari Nama Paket</label>
                        <input type="text" name="search" class="form-control"
                               placeholder="Ketik nama paket..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Harga Minimum</label>
                        <input type="number" name="harga_min" class="form-control"
                               placeholder="Rp 0"
                               value="{{ request('harga_min') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Harga Maximum</label>
                        <input type="number" name="harga_max" class="form-control"
                               placeholder="Rp 10.000.000"
                               value="{{ request('harga_max') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="{{ route('admin.paket-gyms.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Paket Gym</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Gambar</th>
                            <th>Nama Paket</th>
                            <th>Harga</th>
                            <th>Durasi</th>
                            <th>Deskripsi</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paketGyms as $index => $paket)
                        <tr>
                            <td>{{ $paketGyms->firstItem() + $index }}</td>
                            <td>
                                @if($paket->gambar)
                                <img src="{{ asset('storage/' . $paket->gambar) }}"
                                     alt="{{ $paket->nama_paket }}"
                                     class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                     style="width: 60px; height: 60px;">
                                    <i class="fas fa-image fa-2x"></i>
                                </div>
                                @endif
                            </td>
                            <td><strong>{{ $paket->nama_paket }}</strong></td>
                            <td>{{ $paket->formatted_harga }}</td>
                            <td><span class="badge bg-info text-dark">{{ $paket->durasi }}</span></td>
                            <td>{{ Str::limit($paket->deskripsi, 50) }}</td>
                            <td>
                                <a href="{{ route('admin.paket-gyms.edit', $paket) }}"
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.paket-gyms.destroy', $paket) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus paket ini?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada paket gym</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $paketGyms->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
