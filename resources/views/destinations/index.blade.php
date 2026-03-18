@extends('layouts.app') {{-- Menggunakan Layout Public --}}

@section('title', 'Destinasi Wisata')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Jelajahi Destinasi</h1>
        <p class="text-muted">Temukan keindahan alam Pesisir Selatan</p>
    </div>

    <div class="row">
        {{-- PERBAIKAN: Menggunakan variabel $destinations --}}
        @forelse($destinations as $destination)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div style="height: 200px; overflow: hidden;">
                        @if($destination->thumbnail)
                            <img src="{{ Storage::url($destination->thumbnail) }}" 
                                 class="card-img-top w-100 h-100" 
                                 style="object-fit: cover;" 
                                 alt="{{ $destination->name }}">
                        @else
                            <div class="w-100 h-100 bg-secondary d-flex align-items-center justify-content-center text-white">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $destination->name }}</h5>
                        <p class="card-text text-muted small">
                            <i class="bi bi-geo-alt-fill text-danger"></i> 
                            {{ Str::limit($destination->location, 30) }}
                        </p>
                        <p class="card-text">
                            {{ Str::limit($destination->description, 80) }}
                        </p>
                        <a href="{{ route('destinations.show', $destination->slug) }}" class="btn btn-primary w-100">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-geo-alt text-muted" style="font-size: 4rem;"></i>
                <h3 class="mt-3 text-muted">Belum ada destinasi wisata.</h3>
            </div>
        @endforelse
    </div>

    @if($destinations->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $destinations->links() }}
        </div>
    @endif
</div>
@endsection