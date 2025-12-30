@extends('layouts.main')

@section('title', 'Tambah Kecamatan')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Kecamatan</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.kecamatans.index') }}">Kecamatan</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Kecamatan</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.kecamatans.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="provinsi_id" class="form-label">Provinsi <span class="text-danger">*</span></label>
                    <select name="provinsi_id" id="provinsi_id"
                            class="form-select" required>
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach($provinsis as $provinsi)
                        <option value="{{ $provinsi->id }}" {{ old('provinsi_id') == $provinsi->id ? 'selected' : '' }}>
                            {{ $provinsi->nama_provinsi }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="kabupaten_id" class="form-label">Kabupaten <span class="text-danger">*</span></label>
                    <select name="kabupaten_id" id="kabupaten_id"
                            class="form-select @error('kabupaten_id') is-invalid @enderror" required disabled>
                        <option value="">-- Pilih Provinsi Terlebih Dahulu --</option>
                    </select>
                    @error('kabupaten_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nama_kecamatan" class="form-label">Nama Kecamatan <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kecamatan" id="nama_kecamatan"
                           class="form-control @error('nama_kecamatan') is-invalid @enderror"
                           value="{{ old('nama_kecamatan') }}"
                           placeholder="Contoh: Coblong" required>
                    @error('nama_kecamatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('admin.kecamatans.index') }}" class="btn btn-secondary">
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
        const oldKabupatenId = '{{ old('kabupaten_id') }}';

        // Handle provinsi change event
        $('#provinsi_id').on('change', function() {
            const provinsiId = $(this).val();
            const kabupatenSelect = $('#kabupaten_id');

            if (!provinsiId) {
                kabupatenSelect.html('<option value="">-- Pilih Provinsi Terlebih Dahulu --</option>');
                kabupatenSelect.prop('disabled', true);
                kabupatenSelect.trigger('change');
                return;
            }

            // Show loading state
            kabupatenSelect.html('<option value="">Loading...</option>');
            kabupatenSelect.prop('disabled', true);
            kabupatenSelect.trigger('change');

            // Load kabupaten via AJAX
            $.ajax({
                url: `/admin/kecamatans/kabupaten/${provinsiId}`,
                type: 'GET',
                success: function(data) {
                    let options = '<option value="">-- Pilih Kabupaten --</option>';
                    data.forEach(function(kabupaten) {
                        const selected = oldKabupatenId == kabupaten.id ? 'selected' : '';
                        options += `<option value="${kabupaten.id}" ${selected}>${kabupaten.nama_kabupaten}</option>`;
                    });
                    kabupatenSelect.html(options);
                    kabupatenSelect.prop('disabled', false);
                    kabupatenSelect.trigger('change');
                },
                error: function() {
                    kabupatenSelect.html('<option value="">-- Error Loading Data --</option>');
                    kabupatenSelect.prop('disabled', true);
                    kabupatenSelect.trigger('change');
                    alert('Gagal memuat data kabupaten');
                }
            });
        });

        // Trigger on page load if there's old provinsi value
        @if(old('provinsi_id'))
        $('#provinsi_id').trigger('change');
        @endif
    });
</script>
@endsection
@endsection
