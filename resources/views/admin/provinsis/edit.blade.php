@extends('layouts.main')

@section('title', 'Edit Provinsi')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Provinsi</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.provinsis.index') }}">Provinsi</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Provinsi</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.provinsis.update', $provinsi) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_provinsi" class="form-label">Nama Provinsi <span class="text-danger">*</span></label>
                    <input type="text" name="nama_provinsi" id="nama_provinsi"
                           class="form-control @error('nama_provinsi') is-invalid @enderror"
                           value="{{ old('nama_provinsi', $provinsi->nama_provinsi) }}"
                           placeholder="Contoh: Jawa Barat" required>
                    @error('nama_provinsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.provinsis.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
