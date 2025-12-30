@extends('layouts.main')

@section('title', 'Tambah Member')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Member</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.members.index') }}">Member</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Member</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.members.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <h5 class="mb-3 text-primary">Pilih Tipe User</h5>
                <div class="mb-4">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="user_type" id="user_type_existing"
                               value="existing" {{ old('user_type') == 'existing' ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_type_existing">
                            Gunakan User Existing
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="user_type" id="user_type_new"
                               value="new" {{ old('user_type', 'new') == 'new' ? 'checked' : '' }}>
                        <label class="form-check-label" for="user_type_new">
                            Buat User Baru
                        </label>
                    </div>
                </div>

                <!-- Existing User Section -->
                <div id="existing_user_section" style="display: none;">
                    <h5 class="mb-3 text-primary">Pilih User</h5>
                    <div class="mb-3">
                        <label for="user_id" class="form-label">User <span class="text-danger">*</span></label>
                        <select name="user_id" id="user_id" class="form-select">
                            <option value="">-- Pilih User --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                            @endforeach
                        </select>
                        @error('user_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <hr class="my-4">
                </div>

                <!-- New User Section -->
                <div id="new_user_section">
                    <h5 class="mb-3 text-primary">Data Akun User</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}">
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
                                       value="{{ old('phone') }}"
                                       placeholder="08xxxxxxxxxx">
                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror">
                        <small class="text-muted">Minimal 8 karakter</small>
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <hr class="my-4">
                </div>

                <!-- Member Data Section -->
                <h5 class="mb-3 text-primary">Data Member</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}" required>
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
                                   value="{{ old('tanggal_lahir') }}">
                            @error('tanggal_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3"
                              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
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
                                <option value="{{ $provinsi->id }}" {{ old('provinsi_id') == $provinsi->id ? 'selected' : '' }}>
                                    {{ $provinsi->nama_provinsi }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="kabupaten_id" class="form-label">Kabupaten</label>
                            <select name="kabupaten_id" id="kabupaten_id" class="form-select" disabled>
                                <option value="">-- Pilih Provinsi Terlebih Dahulu --</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="kecamatan_id" class="form-label">Kecamatan</label>
                            <select name="kecamatan_id" id="kecamatan_id" class="form-select" disabled>
                                <option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <div id="preview-container" style="display: none;" class="mb-2">
                        <img id="preview-image" src="" alt="Preview" class="img-thumbnail" style="max-width: 300px;">
                    </div>
                    <input type="file" name="foto" id="foto"
                           class="form-control @error('foto') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/jpg">
                    <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB</small>
                    @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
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
        const oldProvinsiId = '{{ old('provinsi_id') }}';
        const oldKabupatenId = '{{ old('kabupaten_id') }}';
        const oldKecamatanId = '{{ old('kecamatan_id') }}';

        // Toggle user type sections
        $('input[name="user_type"]').on('change', function() {
            if ($(this).val() === 'existing') {
                $('#existing_user_section').show();
                $('#new_user_section').hide();
                $('#user_id').attr('required', true);
                $('#email, #password, #phone').attr('required', false);
            } else {
                $('#existing_user_section').hide();
                $('#new_user_section').show();
                $('#user_id').attr('required', false);
                $('#email, #password, #phone').attr('required', true);
            }
        });

        // Trigger on page load
        $('input[name="user_type"]:checked').trigger('change');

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
            } else {
                $('#preview-container').hide();
            }
        });

        // Handle provinsi change
        $('#provinsi_id').on('change', function() {
            const provinsiId = $(this).val();
            const kabupatenSelect = $('#kabupaten_id');
            const kecamatanSelect = $('#kecamatan_id');

            // Reset kabupaten and kecamatan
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
                        const selected = oldKabupatenId == kabupaten.id ? 'selected' : '';
                        options += `<option value="${kabupaten.id}" ${selected}>${kabupaten.nama_kabupaten}</option>`;
                    });
                    kabupatenSelect.html(options);
                    kabupatenSelect.prop('disabled', false).trigger('change');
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
                        const selected = oldKecamatanId == kecamatan.id ? 'selected' : '';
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

        // Trigger on page load if old values exist
        @if(old('provinsi_id'))
        $('#provinsi_id').trigger('change');
        @endif
    });
</script>
@endsection
@endsection
