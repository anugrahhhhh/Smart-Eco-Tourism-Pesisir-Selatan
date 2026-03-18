@extends('layouts.app')

@section('title', 'User Dashboard')

@push('styles')
<style>
    .stat-card {
        border: none;
        border-radius: 12px;
        color: white;
        text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .stat-card.green {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .stat-card.blue {
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    }

    .stat-card.amber {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .stat-card.purple {
        background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);
    }

    .stat-card .card-body {
        position: relative;
        z-index: 1;
    }

    .stat-icon {
        font-size: 3rem;
        opacity: 0.9;
        margin-bottom: 1rem;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.95rem;
        font-weight: 600;
        opacity: 0.95;
    }

    .welcome-header {
        background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .welcome-header h1 {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .welcome-header p {
        font-size: 1.1rem;
        opacity: 0.95;
        margin-bottom: 1.5rem;
    }

    .content-section {
        margin-bottom: 3rem;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
    }

    .section-header i {
        color: var(--primary-color);
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="welcome-header d-flex align-items-center">
        <div class="me-4 d-none d-md-block">
            @if($user->avatar)
                <img src="{{ $user->getAvatarUrl() }}" alt="Avatar" class="rounded-circle border border-3 border-white shadow" style="width: 80px; height: 80px; object-fit: cover;">
            @else
                <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center border border-3 border-white shadow" style="width: 80px; height: 80px;">
                    <i class="bi bi-person text-white" style="font-size: 2.5rem;"></i>
                </div>
            @endif
        </div>
        <div>
            <h1>
                <i class="bi bi-hand-thumbs-up me-2"></i>
                Welcome back, {{ $user->name }}!
            </h1>
            <p class="mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Continue exploring amazing destinations and virtual tours
            </p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card green text-center h-100">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-play-circle"></i>
                    </div>
                    <div class="stat-value">{{ $completedTours }}</div>
                    <div class="stat-label">Tours Completed</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card stat-card blue text-center h-100">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-map"></i>
                    </div>
                    <div class="stat-value">{{ $bookmarkedDestinations->count() }}</div>
                    <div class="stat-label">Destinations</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card stat-card amber text-center h-100">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-user-check"></i>
                    </div>
                    <div class="stat-value" style="font-size: 1.5rem;">{{ $user->role === 'stakeholder' ? 'Stakeholder' : 'Tourist' }}</div>
                    <div class="stat-label">Account Type</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card stat-card purple text-center h-100">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="stat-value" style="font-size: 1.8rem;">{{ $user->created_at->format('M d, Y') }}</div>
                    <div class="stat-label">Member Since</div>
                </div>
            </div>
        </div>
    </div>

    <div class="content-section">
        <div class="section-header">
            <i class="bi bi-compass"></i>
            Featured Destinations
        </div>
        <div class="row g-4">
            @forelse($bookmarkedDestinations as $destination)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        @if($destination->thumbnail)
                            <img src="{{ asset('storage/' . $destination->thumbnail) }}" class="card-img-top" alt="{{ $destination->name }}">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $destination->name }}</h5>
                            <p class="card-text text-muted small flex-grow-1">{{ Str::limit($destination->description, 80) }}</p>
                            <div class="d-flex gap-2 mt-2">
                                <span class="badge bg-success-light text-primary" style="background-color: rgba(16, 185, 129, 0.15);">
                                    <i class="bi bi-eye me-1"></i>{{ $destination->view_count }}
                                </span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('destinations.show', $destination->slug) }}" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-arrow-right me-1"></i>Explore
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center py-4" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>No destinations yet!</strong> Start exploring amazing places.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="content-section">
        <div class="section-header">
            <i class="bi bi-camera-video"></i>
            Virtual Tours
        </div>
        <div class="row g-4">
            @forelse($upcomingTours as $tour)
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        @if($tour->thumbnail)
                            <div style="position: relative; overflow: hidden;">
                                <img src="{{ asset('storage/' . $tour->thumbnail) }}" class="card-img-top" alt="{{ $tour->name }}" style="height: 180px; object-fit: cover;">
                                <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease;" class="tour-overlay">
                                    <i class="bi bi-play-circle-fill text-white" style="font-size: 2.5rem;"></i>
                                </div>
                            </div>
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                                <i class="bi bi-camera-video text-muted" style="font-size: 2.5rem;"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-2">{{ $tour->name }}</h6>
                            <p class="card-text text-muted small flex-grow-1">{{ Str::limit($tour->description, 60) }}</p>
                            <div class="d-flex justify-content-between small text-muted mb-3">
                                <span><i class="bi bi-clock me-1"></i>{{ $tour->duration }} min</span>
                                <span><i class="bi bi-people me-1"></i>{{ $tour->completion_count }}</span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('virtual-tours.show', $tour->slug) }}" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-play-fill me-1"></i>Start Tour
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center py-4" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>No tours available yet!</strong> Check back soon for new experiences.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    .card:hover .tour-overlay {
        opacity: 1 !important;
    }
</style>
@endsection
