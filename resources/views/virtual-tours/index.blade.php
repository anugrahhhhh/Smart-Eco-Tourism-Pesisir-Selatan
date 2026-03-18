@extends('layouts.app')

@section('title', 'Virtual Tours')

@section('content')
<!-- Page Header -->
<section class="hero-section" style="padding: 60px 0;">
    <div class="container hero-content">
        <div class="text-center">
            <h1 class="display-5 fw-bold mb-3">Virtual Tours</h1>
            <p class="lead mb-0">Jelajahi Pantai Carocok dengan pengalaman virtual reality 360°</p>
        </div>
    </div>
</section>

<!-- Tours List -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @forelse($tours as $tour)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        @if($tour->thumbnail)
                            <img src="{{ asset('storage/' . $tour->thumbnail) }}" 
                                 class="card-img-top" 
                                 alt="{{ $tour->name }}">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center">
                                <i class="bi bi-camera-video text-white" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">{{ $tour->name }}</h5>
                            </div>
                            <p class="card-text text-muted small mb-2">
                                <i class="bi bi-pin-map me-1"></i>
                                {{ $tour->destination->name }}
                            </p>
                            <p class="card-text">
                                {{ Str::limit($tour->description, 100) }}
                            </p>
                            <div class="d-flex justify-content-between small text-muted mb-3">
                                <span>
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $tour->duration }} minutes
                                </span>
                                <span>
                                    <i class="bi bi-people me-1"></i>
                                    {{ $tour->completion_count }} completed
                                </span>
                            </div>
                            <div class="small text-muted">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $tour->tourSpots->count() }} tour spots
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                            <a href="{{ route('virtual-tours.show', $tour->slug) }}" 
                               class="btn btn-primary w-100">
                                <i class="bi bi-play-circle me-2"></i>
                                Mulai Virtual Tour
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada virtual tour tersedia
                    </div>
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($tours->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $tours->links() }}
            </div>
        @endif
    </div>
</section>
@endsection