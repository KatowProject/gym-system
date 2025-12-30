@extends('layouts.main')

@section('title', 'Edit Kabupaten')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Kabupaten</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.kabupatens.index') }}">Kabupaten</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Kabupaten</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.kabupatens.update', $kabupaten) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="provinsi_id" class="form-label">Provinsi <span class="text-danger">*</span></label>
                    <select name="provinsi_id" id="provinsi_id"
                            class="form-select @error('provinsi_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach($provinsis as $provinsi)
                        <option value="{{ $provinsi->id }}"
                            {{ old('provinsi_id', $kabupaten->provinsi_id) == $provinsi->id ? 'selected' : '' }}>
                            {{ $provinsi->nama_provinsi }}
                        </option>
                        @endforeach
                    </select>
                    @error('provinsi_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nama_kabupaten" class="form-label">Nama Kabupaten <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kabupaten" id="nama_kabupaten"
                           class="form-control @error('nama_kabupaten') is-invalid @enderror"
                           value="{{ old('nama_kabupaten', $kabupaten->nama_kabupaten) }}"
                           placeholder="Contoh: Bandung" required>
                    @error('nama_kabupaten')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.kabupatens.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
