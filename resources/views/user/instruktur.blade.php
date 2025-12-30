@extends('layouts.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-users"></i> Daftar Instruktur Gym</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($instrukturs as $instruktur)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 shadow-sm border-0">
                                @if($instruktur->foto)
                                <img src="{{ asset('storage/' . $instruktur->foto) }}" class="card-img-top" alt="{{ $instruktur->nama_instruktur }}" style="height: 250px; object-fit: cover;">
                                @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 250px;">
                                    <i class="fas fa-user fa-5x"></i>
                                </div>
                                @endif
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-3">{{ $instruktur->nama_instruktur }}</h5>
                                    <p class="mb-0">
                                        <i class="fas fa-phone"></i> {{ $instruktur->no_telp }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> Belum ada instruktur tersedia.
                            </div>
                        </div>
                        @endforelse
                    </div>

                    @if($instrukturs->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $instrukturs->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
