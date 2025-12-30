@extends('layouts.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-edit"></i> Kelola Data Diri</h5>
                    <a href="{{ route('user.profile.export') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-file-excel"></i> Export Data
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $member->nama) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $member->tanggal_lahir) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                                    <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $member->alamat) }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Provinsi <span class="text-danger">*</span></label>
                                    <select name="provinsi_id" id="provinsi_id" class="form-control select2" required>
                                        <option value="">-- Pilih Provinsi --</option>
                                        @foreach($provinsis as $provinsi)
                                        <option value="{{ $provinsi->id }}" {{ old('provinsi_id', $member->provinsi_id) == $provinsi->id ? 'selected' : '' }}>
                                            {{ $provinsi->nama_provinsi }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kabupaten/Kota <span class="text-danger">*</span></label>
                                    <select name="kabupaten_id" id="kabupaten_id" class="form-control select2" required>
                                        <option value="">-- Pilih Provinsi Terlebih Dahulu --</option>
                                        @foreach($kabupatens as $kabupaten)
                                        <option value="{{ $kabupaten->id }}" {{ old('kabupaten_id', $member->kabupaten_id) == $kabupaten->id ? 'selected' : '' }}>
                                            {{ $kabupaten->nama_kabupaten }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                    <select name="kecamatan_id" id="kecamatan_id" class="form-control select2" required>
                                        <option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>
                                        @foreach($kecamatans as $kecamatan)
                                        <option value="{{ $kecamatan->id }}" {{ old('kecamatan_id', $member->kecamatan_id) == $kecamatan->id ? 'selected' : '' }}>
                                            {{ $kecamatan->nama_kecamatan }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Foto Profil</label>
                                    <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                                    <small class="text-muted">Format: JPG, PNG, JPEG. Max: 2MB</small>
                                </div>

                                <div class="mb-3">
                                    <img id="preview" src="{{ $member->foto ? asset('storage/' . $member->foto) : asset('images/no-image.png') }}"
                                         alt="Preview" style="max-width: 300px; max-height: 300px;" class="img-thumbnail">
                                </div>

                                <div class="alert alert-info">
                                    <strong>Nomor Member:</strong><br>
                                    {{ $member->no_member }}
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap-5'
    });

    // Image preview
    $('#foto').change(function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#preview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    // Cascading dropdown
    $('#provinsi_id').on('change', function() {
        var provinsiId = $(this).val();

        // Reset kabupaten dan kecamatan
        $('#kabupaten_id').html('<option value="">-- Loading... --</option>').val('').trigger('change');
        $('#kecamatan_id').html('<option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>').val('').trigger('change');

        if (provinsiId) {
            $.ajax({
                url: '/user/profile/kabupaten/' + provinsiId,
                type: 'GET',
                success: function(data) {
                    var options = '<option value="">-- Pilih Kabupaten --</option>';
                    $.each(data, function(key, value) {
                        options += '<option value="' + value.id + '">' + value.nama_kabupaten + '</option>';
                    });
                    $('#kabupaten_id').html(options);
                },
                error: function() {
                    $('#kabupaten_id').html('<option value="">-- Error loading data --</option>');
                }
            });
        } else {
            $('#kabupaten_id').html('<option value="">-- Pilih Provinsi Terlebih Dahulu --</option>');
        }
    });

    $('#kabupaten_id').on('change', function() {
        var kabupatenId = $(this).val();

        // Reset kecamatan
        $('#kecamatan_id').html('<option value="">-- Loading... --</option>').val('').trigger('change');

        if (kabupatenId) {
            $.ajax({
                url: '/user/profile/kecamatan/' + kabupatenId,
                type: 'GET',
                success: function(data) {
                    var options = '<option value="">-- Pilih Kecamatan --</option>';
                    $.each(data, function(key, value) {
                        options += '<option value="' + value.id + '">' + value.nama_kecamatan + '</option>';
                    });
                    $('#kecamatan_id').html(options);
                },
                error: function() {
                    $('#kecamatan_id').html('<option value="">-- Error loading data --</option>');
                }
            });
        } else {
            $('#kecamatan_id').html('<option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>');
        }
    });
});
</script>
@endsection
