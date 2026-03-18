@extends('layouts.stakeholder')

@section('title', 'Manage Destinations')

@section('content')
<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="bi bi-geo-alt me-2"></i>Destinasi Wisata</h1>
        <p>Kelola destinasi wisata dan informasi lokasi</p>
    </div>
    <a href="{{ route('stakeholder.destinations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Destinasi Baru
    </a>
</div>

<!-- Destinations Grid -->
<section class="py-4">
    <div class="container">
        <div class="row g-3">
            @forelse($destinations as $destination)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        @if($destination->thumbnail)
                            <img src="{{ asset('storage/' . $destination->thumbnail) }}" 
                                 class="card-img-top" 
                                 alt="{{ $destination->name }}"
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="bi bi-geo-alt text-white" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <h5 class="card-title">{{ $destination->name }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($destination->description, 100) }}</p>
                            
                            <div class="mb-3">
                                <small class="d-block">
                                    <i class="bi bi-geo-fill text-primary me-1"></i>
                                    {{ $destination->latitude }}, {{ $destination->longitude }}
                                </small>
                                <small class="d-block">
                                    <span class="badge bg-{{ $destination->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($destination->status) }}
                                    </span>
                                </small>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-transparent border-top">
                            <div class="btn-group w-100" role="group">
                                <a href="{{ route('stakeholder.destinations.show', $destination) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('stakeholder.destinations.edit', $destination) }}" 
                                   class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('stakeholder.destinations.destroy', $destination) }}" 
                                      class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada destinasi yang terdaftar
                    </div>
                </div>
            @endforelse
        </div>

        @if($destinations->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $destinations->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
