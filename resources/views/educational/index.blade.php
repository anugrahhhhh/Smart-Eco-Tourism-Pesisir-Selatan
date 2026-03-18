@extends('layouts.app')

@section('title', 'Educational Content')

@section('content')
<!-- Page Header -->
<section class="hero-section" style="padding: 60px 0;">
    <div class="container hero-content">
        <div class="text-center">
            <h1 class="display-5 fw-bold mb-3">Konten Edukasi</h1>
            <p class="lead mb-0">Pelajari tentang konservasi laut, budaya lokal, dan ekowisata berkelanjutan</p>
        </div>
    </div>
</section>

<!-- Content Type Filter -->
<section class="py-4" style="background-color: var(--bg-light);">
    <div class="container">
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="{{ route('educational.index') }}" 
               class="btn {{ !request('type') ? 'btn-primary' : 'btn-outline-primary' }}">
                Semua Jenis
            </a>
            <a href="{{ route('educational.index', ['type' => 'article']) }}" 
               class="btn {{ request('type') == 'article' ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="bi bi-file-text me-1"></i>Artikel
            </a>
            <a href="{{ route('educational.index', ['type' => 'video']) }}" 
               class="btn {{ request('type') == 'video' ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="bi bi-play-circle me-1"></i>Video
            </a>
        </div>
    </div>
</section>

<!-- Content List -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @forelse($contents as $content)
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
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-{{ $content->type == 'video' ? 'danger' : 'info' }}">
                                    <i class="bi bi-{{ $content->type == 'video' ? 'play-circle' : 'file-text' }} me-1"></i>
                                    {{ ucfirst($content->type) }}
                                </span>
                                <span class="badge bg-secondary">
                                    <i class="bi bi-eye me-1"></i>
                                    {{ $content->view_count }}
                                </span>
                            </div>
                            <h5 class="card-title">{{ $content->title }}</h5>
                            <p class="card-text">
                                {{ Str::limit(strip_tags($content->content), 120) }}
                            </p>
                            <div class="text-muted small">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $content->created_at->format('d M Y') }}
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                            <a href="{{ route('educational.show', $content->slug) }}" 
                               class="btn btn-primary w-100">
                                <i class="bi bi-book-half me-2"></i>
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada konten edukasi tersedia untuk kategori ini
                    </div>
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($contents->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $contents->links() }}
            </div>
        @endif
    </div>
</section>
@endsection