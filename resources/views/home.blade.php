@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold mb-4">
                    Jelajahi Keindahan<br>Pantai Carocok Painan
                </h1>
                <p class="lead mb-4">
                    Pengalaman wisata virtual yang imersif dengan teknologi VR untuk eksplorasi destinasi wisata berkelanjutan di Pesisir Selatan, Sumatera Barat.
                </p>
                <div class="d-flex gap-3">
                    <a href="{{ route('virtual-tours.index') }}" class="btn btn-light btn-lg">
                        <i class="bi bi-camera-video me-2"></i>
                        Mulai Virtual Tour
                    </a>
                    <a href="{{ route('destinations.index') }}" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-compass me-2"></i>
                        Lihat Destinasi
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <i class="bi bi-globe-asia-australia" style="font-size: 15rem; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Destinations -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Destinasi Populer</h2>
            <p class="section-subtitle">Temukan destinasi wisata terbaik di Pantai Carocok</p>
        </div>
        
        <div class="row g-4">
            @forelse($destinations as $destination)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        @if($destination->thumbnail)
                            <img src="{{ asset('storage/' . $destination->thumbnail) }}" 
                                 class="card-img-top" 
                                 alt="{{ $destination->name }}">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center">
                                <i class="bi bi-image text-white" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">{{ $destination->name }}</h5>
                                <span class="badge badge-primary">
                                    <i class="bi bi-eye me-1"></i>
                                    {{ $destination->view_count }}
                                </span>
                            </div>
                            <p class="card-text text-muted small mb-2">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $destination->location }}
                            </p>
                            <p class="card-text">
                                {{ Str::limit($destination->description, 100) }}
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                            <a href="{{ route('destinations.show', $destination->slug) }}" 
                               class="btn btn-outline-primary w-100">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada destinasi tersedia
                    </div>
                </div>
            @endforelse
        </div>
        
        @if($destinations->count() > 0)
            <div class="text-center mt-5">
                <a href="{{ route('destinations.index') }}" class="btn btn-primary btn-lg">
                    Lihat Semua Destinasi
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Virtual Tours -->
<section class="py-5" style="background-color: var(--bg-light);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Virtual Tours</h2>
            <p class="section-subtitle">Pengalaman tour virtual 360° yang interaktif</p>
        </div>
        
        <div class="row g-4">
            @forelse($virtualTours as $tour)
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        @if($tour->thumbnail)
                            <img src="{{ asset('storage/' . $tour->thumbnail) }}" 
                                 class="card-img-top" 
                                 alt="{{ $tour->name }}">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 180px;">
                                <i class="bi bi-camera-video text-white" style="font-size: 2.5rem;"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <h6 class="card-title">{{ $tour->name }}</h6>
                            <p class="card-text small text-muted mb-3">
                                {{ Str::limit($tour->description, 80) }}
                            </p>
                            <div class="d-flex justify-content-between small text-muted mb-3">
                                <span>
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $tour->duration }} min
                                </span>
                                <span>
                                    <i class="bi bi-people me-1"></i>
                                    {{ $tour->completion_count }}
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                            <a href="{{ route('virtual-tours.show', $tour->slug) }}" 
                               class="btn btn-primary w-100 btn-sm">
                                <i class="bi bi-play-circle me-1"></i>
                                Mulai Tour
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
        
        @if($virtualTours->count() > 0)
            <div class="text-center mt-5">
                <a href="{{ route('virtual-tours.index') }}" class="btn btn-primary btn-lg">
                    Lihat Semua Virtual Tours
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Educational Content -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Konten Edukasi</h2>
            <p class="section-subtitle">Pelajari tentang konservasi laut dan ekowisata berkelanjutan</p>
        </div>
        
        <div class="row g-4">
            @forelse($educationalContents as $content)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        @if($content->thumbnail)
                            <img src="{{ asset('storage/' . $content->thumbnail) }}" 
                                 class="card-img-top" 
                                 alt="{{ $content->title }}">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center">
                                <i class="bi bi-book text-white" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <span class="badge bg-info mb-2">
                                {{ ucfirst(str_replace('_', ' ', $content->category)) }}
                            </span>
                            <h5 class="card-title">{{ $content->title }}</h5>
                            <p class="card-text">
                                {{ Str::limit(strip_tags($content->content), 120) }}
                            </p>
                            <div class="small text-muted">
                                <i class="bi bi-eye me-1"></i>
                                {{ $content->view_count }} views
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                            <a href="{{ route('educational.show', $content->slug) }}" 
                               class="btn btn-outline-primary w-100">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada konten edukasi tersedia
                    </div>
                </div>
            @endforelse
        </div>
        
        @if($educationalContents->count() > 0)
            <div class="text-center mt-5">
                <a href="{{ route('educational.index') }}" class="btn btn-primary btn-lg">
                    Lihat Semua Konten
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Events & Activities Section -->
<section class="py-5" style="background-color: var(--bg-light);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Bergabunglah dengan Kami</h2>
            <p class="section-subtitle">Ikuti event wisata dan aktivitas konservasi kami</p>
        </div>

        <div class="row g-4 mb-5">
            <!-- Events Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm" style="pointer-events: auto;">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-calendar-event" style="font-size: 3rem; color: var(--primary-color);"></i>
                        <h4 class="mt-3 mb-2">Event Wisata</h4>
                        <p class="text-muted mb-4">
                            Temukan dan ikuti event wisata menarik yang diselenggarakan oleh para stakeholder lokal.
                        </p>
                        <a href="{{ route('tourist.events.index') }}" class="btn btn-primary" style="position: relative; z-index: 10; pointer-events: auto;">
                            <i class="bi bi-arrow-right me-2"></i>Lihat Event
                        </a>
                    </div>
                </div>
            </div>

            <!-- Activities Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm" style="pointer-events: auto;">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-leaf" style="font-size: 3rem; color: #10b981;"></i>
                        <h4 class="mt-3 mb-2">Aktivitas Konservasi</h4>
                        <p class="text-muted mb-4">
                            Jadilah bagian dari gerakan pelestarian lingkungan dengan mendaftar sebagai relawan.
                        </p>
                        <a href="{{ route('tourist.activities.index') }}" class="btn btn-success" style="position: relative; z-index: 10; pointer-events: auto;">
                            <i class="bi bi-arrow-right me-2"></i>Lihat Aktivitas
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reports Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm" style="pointer-events: auto;">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-file-earmark-text" style="font-size: 3rem; color: #f59e0b;"></i>
                        <h4 class="mt-3 mb-2">Laporan Lingkungan</h4>
                        <p class="text-muted mb-4">
                            Lihat laporan kondisi lingkungan dan upaya konservasi di setiap destinasi wisata.
                        </p>
                        <a href="{{ route('tourist.reports.index') }}" class="btn btn-warning" style="position: relative; z-index: 10; pointer-events: auto;">
                            <i class="bi bi-arrow-right me-2"></i>Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 text-white mb-4 mb-lg-0">
                <h2 class="mb-3">Siap untuk Menjelajahi?</h2>
                <p class="lead mb-0">
                    Mulai petualangan virtual Anda sekarang dan temukan keindahan Pantai Carocok Painan dari mana saja.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('map.index') }}" class="btn btn-light btn-lg me-2 mb-2">
                    <i class="bi bi-map me-2"></i>
                    Lihat Peta
                </a>
                <a href="{{ route('virtual-tours.index') }}" class="btn btn-outline-light btn-lg mb-2">
                    <i class="bi bi-camera-video me-2"></i>
                    Virtual Tour
                </a>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    .card-body a,
    .card-body .btn,
    a.btn,
    button.btn {
        pointer-events: auto !important;
        position: relative;
        z-index: 10;
    }
</style>
@endpush
@endsection
