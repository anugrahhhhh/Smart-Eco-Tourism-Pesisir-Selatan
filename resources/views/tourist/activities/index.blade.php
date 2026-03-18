@extends('layouts.app')

@section('title', 'Kegiatan Konservasi')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1><i class="bi bi-leaf me-2"></i>Kegiatan Konservasi</h1>
            <p class="text-muted">Bergabunglah dengan kegiatan pelestarian lingkungan kami</p>
        </div>
    </div>

    @if($activities->count() > 0)
        <div class="row g-4">
            @foreach($activities as $activity)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm hover-shadow" style="transition: box-shadow 0.3s ease; pointer-events: auto;">
                        @if($activity->image)
                            <img src="{{ asset('storage/' . $activity->image) }}" class="card-img-top" alt="{{ $activity->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $activity->title }}</h5>
                            <p class="text-muted">
                                <i class="bi bi-geo-alt me-1"></i>{{ $activity->destination?->name ?? 'No Destination' }}
                            </p>
                            <hr>
                            <p><strong>Kategori:</strong> <span class="badge bg-light text-dark">{{ ucfirst($activity->category) }}</span></p>
                            <p><strong>Mulai:</strong> {{ $activity->start_date->format('d M Y') }}</p>
                            <p><strong>Relawan:</strong> {{ $activity->volunteers_count ?? 0 }} orang</p>
                            <div class="mb-3">
                                <span class="badge bg-{{ $activity->status == 'planned' ? 'secondary' : ($activity->status == 'in_progress' ? 'warning' : 'success') }}">
                                    {{ ucfirst(str_replace('_', ' ', $activity->status)) }}
                                </span>
                            </div>
                            <a href="{{ route('tourist.activities.show', $activity) }}" class="btn btn-success btn-sm w-100" style="position: relative; z-index: 10; pointer-events: auto;">
                                <i class="bi bi-eye me-1"></i>Lihat Detail & Daftar
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($activities->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $activities->links() }}
            </div>
        @endif
    @else
        <div class="alert alert-info" role="alert">
            <i class="bi bi-info-circle me-2"></i>Belum ada kegiatan konservasi tersedia saat ini.
        </div>
    @endif
</div>

<style>
    .hover-shadow:hover {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endsection
