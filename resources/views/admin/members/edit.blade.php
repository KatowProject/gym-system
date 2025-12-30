@extends('layouts.main')

@section('title', 'Edit Member')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Member</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Member</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Member</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.members.update', $member) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h5 class="mb-3 text-primary">Data User ({{ $member->user->email }})</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $member->user->email) }}" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phone" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $member->user->phone) }}"
                                   placeholder="08xxxxxxxxxx" required>
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <h5 class="mb-3 text-primary">Data Member</h5>

                <div class="mb-3">
                    <label class="form-label">No. Member</label>
                    <input type="text" class="form-control" value="{{ $member->no_member }}" disabled>
                    <small class="text-muted">No. member tidak dapat diubah</small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', $member->nama) }}" required>
                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                   class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                   value="{{ old('tanggal_lahir', $member->tanggal_lahir?->format('Y-m-d')) }}">
                            @error('tanggal_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3"
                              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $member->alamat) }}</textarea>
                    @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="provinsi_id" class="form-label">Provinsi</label>
                            <select name="provinsi_id" id="provinsi_id" class="form-select">
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach($provinsis as $provinsi)
                                <option value="{{ $provinsi->id }}"
                                    {{ old('provinsi_id', $member->provinsi_id) == $provinsi->id ? 'selected' : '' }}>
                                    {{ $provinsi->nama_provinsi }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="kabupaten_id" class="form-label">Kabupaten</label>
                            <select name="kabupaten_id" id="kabupaten_id" class="form-select">
                                <option value="">-- Pilih Kabupaten --</option>
                                @foreach($kabupatens as $kabupaten)
                                <option value="{{ $kabupaten->id }}"
                                    {{ old('kabupaten_id', $member->kabupaten_id) == $kabupaten->id ? 'selected' : '' }}>
                                    {{ $kabupaten->nama_kabupaten }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="kecamatan_id" class="form-label">Kecamatan</label>
                            <select name="kecamatan_id" id="kecamatan_id" class="form-select">
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach($kecamatans as $kecamatan)
                                <option value="{{ $kecamatan->id }}"
                                    {{ old('kecamatan_id', $member->kecamatan_id) == $kecamatan->id ? 'selected' : '' }}>
                                    {{ $kecamatan->nama_kecamatan }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <div id="preview-container" class="mb-2" style="{{ $member->foto ? '' : 'display: none;' }}">
                        <img id="preview-image"
                             src="{{ $member->foto ? asset('storage/' . $member->foto) : '' }}"
                             alt="Preview" class="img-thumbnail" style="max-width: 300px;">
                    @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">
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
        const initialProvinsiId = '{{ old('provinsi_id', $member->provinsi_id) }}';
        const initialKabupatenId = '{{ old('kabupaten_id', $member->kabupaten_id) }}';
        const initialKecamatanId = '{{ old('kecamatan_id', $member->kecamatan_id) }}';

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

        // Handle provinsi change
        $('#provinsi_id').on('change', function() {
            const provinsiId = $(this).val();
            const kabupatenSelect = $('#kabupaten_id');
            const kecamatanSelect = $('#kecamatan_id');

            // Reset kecamatan
            kecamatanSelect.html('<option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>');
            kecamatanSelect.prop('disabled', true).trigger('change');

            if (!provinsiId) {
                kabupatenSelect.html('<option value="">-- Pilih Provinsi Terlebih Dahulu --</option>');
                kabupatenSelect.prop('disabled', true).trigger('change');
                return;
            }

            kabupatenSelect.html('<option value="">Loading...</option>');
            kabupatenSelect.prop('disabled', true).trigger('change');

            // Load kabupaten via AJAX
            $.ajax({
                url: `/admin/members/kabupaten/${provinsiId}`,
                type: 'GET',
                success: function(data) {
                    let options = '<option value="">-- Pilih Kabupaten --</option>';
                    data.forEach(function(kabupaten) {
                        const selected = initialKabupatenId == kabupaten.id ? 'selected' : '';
                        options += `<option value="${kabupaten.id}" ${selected}>${kabupaten.nama_kabupaten}</option>`;
                    });
                    kabupatenSelect.html(options);
                    kabupatenSelect.prop('disabled', false).trigger('change');

                    // Trigger kabupaten change to load kecamatan
                    if (initialKabupatenId) {
                        kabupatenSelect.trigger('change');
                    }
                },
                error: function() {
                    kabupatenSelect.html('<option value="">-- Error Loading Data --</option>');
                    alert('Gagal memuat data kabupaten');
                }
            });
        });

        // Handle kabupaten change
        $('#kabupaten_id').on('change', function() {
            const kabupatenId = $(this).val();
            const kecamatanSelect = $('#kecamatan_id');

            if (!kabupatenId) {
                kecamatanSelect.html('<option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>');
                kecamatanSelect.prop('disabled', true).trigger('change');
                return;
            }

            kecamatanSelect.html('<option value="">Loading...</option>');
            kecamatanSelect.prop('disabled', true).trigger('change');

            // Load kecamatan via AJAX
            $.ajax({
                url: `/admin/members/kecamatan/${kabupatenId}`,
                type: 'GET',
                success: function(data) {
                    let options = '<option value="">-- Pilih Kecamatan --</option>';
                    data.forEach(function(kecamatan) {
                        const selected = initialKecamatanId == kecamatan.id ? 'selected' : '';
                        options += `<option value="${kecamatan.id}" ${selected}>${kecamatan.nama_kecamatan}</option>`;
                    });
                    kecamatanSelect.html(options);
                    kecamatanSelect.prop('disabled', false).trigger('change');
                },
                error: function() {
                    kecamatanSelect.html('<option value="">-- Error Loading Data --</option>');
                    alert('Gagal memuat data kecamatan');
                }
            });
        });

        // Trigger on page load if provinsi exists
        @if($member->provinsi_id)
        // Don't trigger immediately to avoid duplicate AJAX calls
        // The initial values are already set in the blade template
        @endif
    });
</script>
@endsection
@endsection
