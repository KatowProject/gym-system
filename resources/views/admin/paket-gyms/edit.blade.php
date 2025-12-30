@extends('layouts.main')

@section('title', 'Edit Paket Gym')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Paket Gym</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.paket-gyms.index') }}">Paket Gym</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Paket Gym</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.paket-gyms.update', $paketGym) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_paket" class="form-label">Nama Paket <span class="text-danger">*</span></label>
                            <input type="text" name="nama_paket" id="nama_paket"
                                   class="form-control @error('nama_paket') is-invalid @enderror"
                                   value="{{ old('nama_paket', $paketGym->nama_paket) }}"
                                   placeholder="Contoh: Paket Silver" required>
                            @error('nama_paket')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                            <input type="number" name="harga" id="harga"
                                   class="form-control @error('harga') is-invalid @enderror"
                                   value="{{ old('harga', $paketGym->harga) }}"
                                   placeholder="500000" min="0" required>
                            @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="durasi" class="form-label">Durasi <span class="text-danger">*</span></label>
                            <input type="text" name="durasi" id="durasi"
                                   class="form-control @error('durasi') is-invalid @enderror"
                                   value="{{ old('durasi', $paketGym->durasi) }}"
                                   placeholder="Contoh: 1 Bulan" required>
                            @error('durasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Deskripsikan paket gym ini...">{{ old('deskripsi', $paketGym->deskripsi) }}</textarea>
                    @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="gambar" class="form-label">Gambar</label>
                    <div id="preview-container" class="mb-2" style="{{ $paketGym->gambar ? '' : 'display: none;' }}">
                        <img id="preview-image"
                             src="{{ $paketGym->gambar ? asset('storage/' . $paketGym->gambar) : '' }}"
                             alt="Preview"
                             class="img-thumbnail" style="max-width: 300px;">
                    </div>
                    <input type="file" name="gambar" id="gambar"
                           class="form-control @error('gambar') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/jpg">
                    <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah gambar</small>
                    @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.paket-gyms.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
    $(document).ready(function() {
        // Image preview
        $('#gambar').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview-image').attr('src', e.target.result);
                    $('#preview-container').show();
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
@endsection
