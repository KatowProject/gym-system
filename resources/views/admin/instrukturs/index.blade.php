@extends('layouts.main')

@section('title', 'Kelola Instruktur')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Instruktur</h1>
        <a href="{{ route('admin.instrukturs.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Instruktur
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Instruktur</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Foto</th>
                            <th>Nama Instruktur</th>
                            <th>No. Telepon</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instrukturs as $index => $instruktur)
                        <tr>
                            <td>{{ $instrukturs->firstItem() + $index }}</td>
                            <td>
                                @if($instruktur->foto)
                                <img src="{{ asset('storage/' . $instruktur->foto) }}"
                                     alt="{{ $instruktur->nama_instruktur }}"
                                     class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                     style="width: 60px; height: 60px;">
                                    <i class="fas fa-user fa-2x"></i>
                                </div>
                                @endif
                            </td>
                            <td>{{ $instruktur->nama_instruktur }}</td>
                            <td>{{ $instruktur->no_telp ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.instrukturs.edit', $instruktur) }}"
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.instrukturs.destroy', $instruktur) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus instruktur ini?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-user-times fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada instruktur</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $instrukturs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
