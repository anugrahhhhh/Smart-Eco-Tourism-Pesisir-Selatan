@extends('layouts.app')

@section('title', 'Environmental Reports')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1><i class="bi bi-file-earmark-text me-2"></i>Laporan Lingkungan</h1>
            <p class="text-muted">Lihat laporan kondisi lingkungan dan upaya konservasi di setiap destinasi wisata</p>
        </div>
    </div>

    @if($reports->count() > 0)
        <div class="row g-4">
            @foreach($reports as $report)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm hover-shadow" style="transition: box-shadow 0.3s ease; pointer-events: auto;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="flex-grow-1">
                                    <h6 class="card-title mb-2">
                                        @switch($report->report_type)
                                            @case('pollution')
                                                <i class="bi bi-exclamation-circle text-danger me-1"></i>Polusi
                                                @break
                                            @case('wildlife_damage')
                                                <i class="bi bi-exclamation-circle text-warning me-1"></i>Kerusakan Satwa Liar
                                                @break
                                            @case('vegetation_loss')
                                                <i class="bi bi-exclamation-circle text-info me-1"></i>Kehilangan Vegetasi
                                                @break
                                            @case('natural_disaster')
                                                <i class="bi bi-exclamation-triangle text-danger me-1"></i>Bencana Alam
                                                @break
                                            @default
                                                <i class="bi bi-info-circle me-1"></i>Laporan Lainnya
                                        @endswitch
                                    </h6>
                                </div>
                                @switch($report->severity)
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
                            </div>
                            
                            <p class="small text-muted mb-2">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $report->destination?->name ?? 'Destinasi' }}
                            </p>
                            
                            <p class="small mb-3">{{ Str::limit($report->description, 80) }}</p>
                            
                            <small class="text-muted d-block mb-3">
                                <i class="bi bi-calendar me-1"></i>
                                {{ $report->reported_at->format('d M Y H:i') }}
                            </small>
                            
                            @if($report->impact)
                                <small class="text-muted d-block mb-3">
                                    <i class="bi bi-lightning-fill me-1"></i>
                                    <strong>Dampak:</strong> {{ $report->impact }}
                                </small>
                            @endif
                            
                            <a href="{{ route('tourist.reports.show', $report) }}" class="btn btn-primary btn-sm w-100" style="position: relative; z-index: 10; pointer-events: auto;">
                                <i class="bi bi-eye me-1"></i>Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($reports->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $reports->links() }}
            </div>
        @endif
    @else
        <div class="alert alert-info" role="alert">
            <i class="bi bi-info-circle me-2"></i>Belum ada laporan lingkungan tersedia saat ini.
        </div>
    @endif
</div>

<style>
    .hover-shadow:hover {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endsection
