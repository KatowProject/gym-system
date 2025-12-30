@extends('layouts.main')

@section('title', 'Edit Jadwal')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Jadwal</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.jadwals.index') }}">Jadwal</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Jadwal</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.jadwals.update', $jadwal) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="paket_gym_id" class="form-label">Paket Gym <span class="text-danger">*</span></label>
                            <select name="paket_gym_id" id="paket_gym_id"
                                    class="form-select @error('paket_gym_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Paket Gym --</option>
                                @foreach($paketGyms as $paket)
                                <option value="{{ $paket->id }}"
                                    {{ (old('paket_gym_id', $jadwal->paket_gym_id) == $paket->id) ? 'selected' : '' }}>
                                    {{ $paket->nama_paket }}
                                </option>
                                @endforeach
                            </select>
                            @error('paket_gym_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="instruktur_id" class="form-label">Instruktur <span class="text-danger">*</span></label>
                            <select name="instruktur_id" id="instruktur_id"
                                    class="form-select @error('instruktur_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Instruktur --</option>
                                @foreach($instrukturs as $instruktur)
                                <option value="{{ $instruktur->id }}"
                                    {{ (old('instruktur_id', $jadwal->instruktur_id) == $instruktur->id) ? 'selected' : '' }}>
                                    {{ $instruktur->nama_instruktur }}
                                </option>
                                @endforeach
                            </select>
                            @error('instruktur_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="hari" class="form-label">Hari <span class="text-danger">*</span></label>
                            <select name="hari" id="hari"
                                    class="form-select @error('hari') is-invalid @enderror" required>
                                <option value="">-- Pilih Hari --</option>
                                @foreach($hariOptions as $hari)
                                <option value="{{ $hari }}"
                                    {{ (old('hari', $jadwal->hari) == $hari) ? 'selected' : '' }}>
                                    {{ $hari }}
                                </option>
                                @endforeach
                            </select>
                            @error('hari')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_mulai" id="jam_mulai"
                                   class="form-control @error('jam_mulai') is-invalid @enderror"
                                   value="{{ old('jam_mulai', \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i')) }}" required>
                            @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_selesai" id="jam_selesai"
                                   class="form-control @error('jam_selesai') is-invalid @enderror"
                                   value="{{ old('jam_selesai', \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i')) }}" required>
                            @error('jam_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.jadwals.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
