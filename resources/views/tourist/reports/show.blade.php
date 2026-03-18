@extends('layouts.app')

@section('title', 'Laporan Lingkungan')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('destinations.show', $environmentalReport->destination->slug) }}#reports" class="btn btn-outline-secondary btn-sm mb-3" style="position: relative; z-index: 10; pointer-events: auto;">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
            <h1 class="mb-3">
                <i class="bi bi-file-earmark-text me-2"></i>Laporan Lingkungan
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Description -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Deskripsi</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">{{ $environmentalReport->description }}</p>
                </div>
            </div>

            <!-- Report Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Detail Laporan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small d-block mb-1">Tipe Laporan:</label>
                            <p class="mb-0">
                                @switch($environmentalReport->report_type)
                                    @case('pollution')
                                        <span class="badge bg-danger">Polusi</span>
                                        @break
                                    @case('wildlife_damage')
                                        <span class="badge bg-warning text-dark">Kerusakan Satwa Liar</span>
                                        @break
                                    @case('vegetation_loss')
                                        <span class="badge bg-info">Kehilangan Vegetasi</span>
                                        @break
                                    @case('natural_disaster')
                                        <span class="badge bg-danger">Bencana Alam</span>
                                        @break
                                @endswitch
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small d-block mb-1">Status:</label>
                            <p class="mb-0">
                                @switch($environmentalReport->status)
                                    @case('pending')
                                        <span class="badge bg-secondary"><i class="bi bi-hourglass-split me-1"></i>Menunggu</span>
                                        @break
                                    @case('in_progress')
                                        <span class="badge bg-primary"><i class="bi bi-arrow-repeat me-1"></i>Dalam Proses</span>
                                        @break
                                    @case('resolved')
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Diselesaikan</span>
                                        @break
                                @endswitch
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small d-block mb-1">Tingkat Keparahan:</label>
                            <p class="mb-0">
                                @switch($environmentalReport->severity)
                                    @case('critical')
                                        <span class="badge bg-danger">Kritis</span>
                                        @break
                                    @case('high')
                                        <span class="badge bg-warning text-dark">Tinggi</span>
                                        @break
                                    @case('medium')
                                        <span class="badge bg-info">Sedang</span>
                                        @break
                                    @case('low')
                                        <span class="badge bg-success">Rendah</span>
                                        @break
                                @endswitch
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small d-block mb-1">Dilaporkan:</label>
                            <p class="mb-0">
                                <i class="bi bi-calendar me-1"></i>
                                {{ $environmentalReport->reported_at->format('d M Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Impact/Consequences -->
            @if($environmentalReport->impact)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Dampak/Konsekuensi</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">{{ $environmentalReport->impact }}</p>
                    </div>
                </div>
            @endif

            <!-- Action Taken -->
            @if($environmentalReport->action_taken)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Tindakan yang Diambil</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">{{ $environmentalReport->action_taken }}</p>
                    </div>
                </div>
            @endif

            <!-- Resolved Date -->
            @if($environmentalReport->resolved_at)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Diselesaikan Pada</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            <i class="bi bi-check-circle-fill text-success me-1"></i>
                            {{ $environmentalReport->resolved_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>
            @endif

            <!-- Image -->
            @if($environmentalReport->image)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Dokumentasi</h5>
                    </div>
                    <div class="card-body">
                        <img src="{{ Storage::url($environmentalReport->image) }}" 
                             alt="Laporan" 
                             class="img-fluid rounded"
                             style="max-height: 400px; object-fit: cover;">
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Destination Card -->
            @if($environmentalReport->destination)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Destinasi</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            @if($environmentalReport->destination->thumbnail)
                                <img src="{{ asset('storage/' . $environmentalReport->destination->thumbnail) }}" 
                                     alt="{{ $environmentalReport->destination->name }}"
                                     class="rounded me-3"
                                     style="width: 60px; height: 60px; object-fit: cover;">
                            @endif
                            <div>
                                <h6 class="mb-1">{{ $environmentalReport->destination->name }}</h6>
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $environmentalReport->destination->location }}
                                </small>
                            </div>
                        </div>
                        <a href="{{ route('destinations.show', $environmentalReport->destination->slug) }}" 
                           class="btn btn-sm btn-outline-primary w-100"
                           style="pointer-events: auto;">
                            <i class="bi bi-eye me-1"></i>Lihat Destinasi
                        </a>
                    </div>
                </div>
            @endif

            <!-- Reporter Card -->
            @if($environmentalReport->stakeholder)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Pelapor</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <div class="mb-3">
                                <i class="bi bi-person-circle" style="font-size: 3rem; color: #10b981;"></i>
                            </div>
                            <h6 class="mb-1">{{ $environmentalReport->stakeholder->name }}</h6>
                            <small class="text-muted d-block">
                                <i class="bi bi-envelope me-1"></i>
                                {{ $environmentalReport->stakeholder->email }}
                            </small>
                            @if($environmentalReport->stakeholder->phone)
                                <small class="text-muted d-block">
                                    <i class="bi bi-telephone me-1"></i>
                                    {{ $environmentalReport->stakeholder->phone }}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Timeline Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Timeline</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker" style="background-color: #10b981;">
                                <i class="bi bi-file-earmark text-white" style="font-size: 0.8rem;"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 small">Dilaporkan</h6>
                                <small class="text-muted">{{ $environmentalReport->reported_at->format('d M Y H:i') }}</small>
                            </div>
                        </div>

                        @if($environmentalReport->resolved_at)
                            <div class="timeline-item">
                                <div class="timeline-marker" style="background-color: #059669;">
                                    <i class="bi bi-check-circle text-white" style="font-size: 0.8rem;"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 small">Diselesaikan</h6>
                                    <small class="text-muted">{{ $environmentalReport->resolved_at->format('d M Y H:i') }}</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .timeline {
        position: relative;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e5e7eb;
    }

    .timeline-item {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .timeline-marker {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush
@endsection
