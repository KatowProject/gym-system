@extends('layouts.main')

@section('title', 'Data Master Kecamatan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Master Kecamatan</h1>
        <a href="{{ route('admin.kecamatans.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Kecamatan
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kecamatan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Kecamatan</th>
                            <th width="20%">Kabupaten</th>
                            <th width="20%">Provinsi</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kecamatans as $index => $kecamatan)
                        <tr>
                            <td>{{ $kecamatans->firstItem() + $index }}</td>
                            <td>{{ $kecamatan->nama_kecamatan }}</td>
                            <td>{{ $kecamatan->kabupaten->nama_kabupaten }}</td>
                            <td>{{ $kecamatan->kabupaten->provinsi->nama_provinsi }}</td>
                            <td>
                                <a href="{{ route('admin.kecamatans.edit', $kecamatan) }}"
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.kecamatans.destroy', $kecamatan) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus kecamatan ini?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data kecamatan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $kecamatans->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
