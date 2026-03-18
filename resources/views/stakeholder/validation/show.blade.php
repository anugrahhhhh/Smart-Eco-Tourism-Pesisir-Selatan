@extends('layouts.stakeholder')

@section('title', 'Validate Content')

@section('content')
<!-- Page Header -->
<section class="py-4" style="background-color: var(--bg-light);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">Review Konten</h2>
                <p class="text-muted mb-0">Periksa dan validasi konten edukasi</p>
            </div>
            <a href="{{ route('stakeholder.validation.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</section>

<!-- Content Details -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h3>{{ $content->title }}</h3>
                                <p class="text-muted">
                                    <i class="bi bi-pin-map me-1"></i>{{ $content->destination?->name ?? 'No Destination' }}
                                </p>
                            </div>
                            <span class="badge bg-{{ $content->type == 'video' ? 'danger' : 'info' }} fs-6">
                                {{ ucfirst($content->type) }}
                            </span>
                        </div>

                        @if($content->thumbnail)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $content->thumbnail) }}" 
                                     class="img-fluid rounded" 
                                     alt="{{ $content->title }}">
                            </div>
                        @endif

                        <h5 class="mt-4 mb-3">Deskripsi</h5>
                        <div class="card bg-light mb-3">
                            <div class="card-body">
                                {!! nl2br(e($content->content)) !!}
                            </div>
                        </div>

                        @if($content->video_url)
                            <h5 class="mt-4 mb-3">Video</h5>
                            <p><a href="{{ $content->video_url }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-link-45deg me-1"></i>Lihat Video
                            </a></p>
                        @endif

                        @if($content->journal_url)
                            <h5 class="mt-4 mb-3">Referensi</h5>
                            <p><a href="{{ $content->journal_url }}" target="_blank" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-book me-1"></i>Lihat Jurnal
                            </a></p>
                        @endif

                        <hr class="my-4">

                        <h5>Informasi Pengajuan</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Pembuat Konten:</strong></p>
                                <p class="text-muted">{{ $content->submittedBy?->name ?? 'System' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Tanggal Pengajuan:</strong></p>
                                <p class="text-muted">{{ $content->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Validation Panel -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Validasi Konten</h5>
                    </div>
                    <div class="card-body">
                        @if($content->validation_status === 'pending')
                            <p class="text-muted mb-3">Status: <span class="badge bg-warning">Menunggu Validasi</span></p>
                            
                            <!-- Approve Form -->
                            <form method="POST" action="{{ route('stakeholder.validation.approve', $content) }}" class="mb-3">
                                @csrf
                                <div class="mb-3">
                                    <label for="validation_notes" class="form-label">Catatan (Optional)</label>
                                    <textarea class="form-control" id="validation_notes" name="validation_notes" 
                                              rows="3" placeholder="Tambahkan catatan atau feedback..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle me-2"></i>Setujui Konten
                                </button>
                            </form>

                            <!-- Reject Form -->
                            <form method="POST" action="{{ route('stakeholder.validation.reject', $content) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="rejection_notes" class="form-label">Alasan Penolakan *</label>
                                    <textarea class="form-control" id="rejection_notes" name="validation_notes" 
                                              rows="3" placeholder="Jelaskan alasan penolakan..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger w-100"
                                        onclick="return confirm('Apakah Anda yakin ingin menolak konten ini?')">
                                    <i class="bi bi-x-circle me-2"></i>Tolak Konten
                                </button>
                            </form>
                        @else
                            <div class="alert alert-info mb-0">
                                <p class="mb-1"><strong>Status Validasi:</strong></p>
                                <p class="mb-2">
                                    <span class="badge bg-{{ $content->validation_status === 'approved' ? 'success' : 'danger' }} fs-6">
                                        {{ ucfirst($content->validation_status) }}
                                    </span>
                                </p>
                                
                                @if($content->validated_by)
                                    <p class="mb-1"><small><strong>Divalidasi oleh:</strong> {{ $content->validatedBy->name }}</small></p>
                                @endif
                                
                                @if($content->validated_at)
                                    <p class="mb-1"><small><strong>Tanggal Validasi:</strong> {{ $content->validated_at->format('d M Y H:i') }}</small></p>
                                @endif
                                
                                @if($content->validation_notes)
                                    <p class="mb-0"><small><strong>Catatan:</strong> {{ $content->validation_notes }}</small></p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Content Stats -->
                <div class="card mt-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Statistik</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <i class="bi bi-eye me-2"></i>
                            <strong>Total Dilihat:</strong> {{ $content->view_count }}
                        </p>
                        <p class="mb-2">
                            <i class="bi bi-calendar3 me-2"></i>
                            <strong>Dibuat:</strong> {{ $content->created_at->format('d M Y') }}
                        </p>
                        <p class="mb-0">
                            <i class="bi bi-file-earmark me-2"></i>
                            <strong>Status Publikasi:</strong> 
                            <span class="badge bg-{{ $content->status === 'published' ? 'success' : 'secondary' }}">
                                {{ ucfirst($content->status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
