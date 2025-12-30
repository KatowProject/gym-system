@extends('layouts.main')

@section('title', 'Data Master Kabupaten')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Master Kabupaten</h1>
        <a href="{{ route('admin.kabupatens.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Kabupaten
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
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kabupaten</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Kabupaten</th>
                            <th width="20%">Provinsi</th>
                            <th width="15%">Jumlah Kecamatan</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kabupatens as $index => $kabupaten)
                        <tr>
                            <td>{{ $kabupatens->firstItem() + $index }}</td>
                            <td>{{ $kabupaten->nama_kabupaten }}</td>
                            <td>{{ $kabupaten->provinsi->nama_provinsi }}</td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $kabupaten->kecamatans_count }} Kecamatan</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.kabupatens.edit', $kabupaten) }}"
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.kabupatens.destroy', $kabupaten) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus kabupaten ini?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-city fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data kabupaten</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $kabupatens->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
