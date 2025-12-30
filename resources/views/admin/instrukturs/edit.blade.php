@extends('layouts.main')

@section('title', 'Edit Instruktur')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Instruktur</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.instrukturs.index') }}">Instruktur</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Instruktur</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.instrukturs.update', $instruktur) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_instruktur" class="form-label">Nama Instruktur <span class="text-danger">*</span></label>
                            <input type="text" name="nama_instruktur" id="nama_instruktur"
                                   class="form-control @error('nama_instruktur') is-invalid @enderror"
                                   value="{{ old('nama_instruktur', $instruktur->nama_instruktur) }}" required>
                            @error('nama_instruktur')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="no_telp" class="form-label">No. Telepon</label>
                            <input type="text" name="no_telp" id="no_telp"
                                   class="form-control @error('no_telp') is-invalid @enderror"
                                   value="{{ old('no_telp', $instruktur->no_telp) }}"
                                   placeholder="08xxxxxxxxxx">
                            @error('no_telp')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <div id="preview-container" class="mb-2" style="{{ $instruktur->foto ? '' : 'display: none;' }}">
                        <img id="preview-image"
                             src="{{ $instruktur->foto ? asset('storage/' . $instruktur->foto) : '' }}"
                             alt="Preview"
                             class="img-thumbnail" style="max-width: 300px;">
                    </div>
                    <input type="file" name="foto" id="foto"
                           class="form-control @error('foto') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/jpg">
                    <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah foto</small>
                    @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.instrukturs.index') }}" class="btn btn-secondary">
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
        $('#foto').on('change', function(e) {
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
