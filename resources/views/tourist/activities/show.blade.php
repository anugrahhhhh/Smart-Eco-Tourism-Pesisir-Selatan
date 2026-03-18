@extends('layouts.app')

@section('title', $activity->title)

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>{{ $activity->title }}</h1>
            <p class="text-muted text-lg">
                <i class="bi bi-geo-alt me-2"></i>{{ $activity->destination?->name ?? 'No Destination' }}
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-{{ $activity->status == 'planned' ? 'secondary' : ($activity->status == 'in_progress' ? 'warning' : 'success') }} p-2">
                {{ ucfirst(str_replace('_', ' ', $activity->status)) }}
            </span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            @if($activity->image)
                <div class="card mb-4">
                    <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}" class="card-img-top" style="height: 400px; object-fit: cover;">
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Deskripsi Kegiatan</h5>
                    <p>{{ $activity->description }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Detail Kegiatan</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Kategori:</strong><br><span class="badge bg-light text-dark">{{ ucfirst($activity->category) }}</span></p>
                            <p><strong>Tanggal Mulai:</strong><br>{{ $activity->start_date->format('d M Y H:i') }}</p>
                            @if($activity->end_date)
                                <p><strong>Tanggal Berakhir:</strong><br>{{ $activity->end_date->format('d M Y H:i') }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <p><strong>Relawan Terdaftar:</strong><br>{{ $volunteerCount }} orang</p>
                            @if($activity->results)
                                <p><strong>Hasil:</strong><br>{{ $activity->results }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Informasi</h5>
                    <p>
                        <strong>Status:</strong><br>
                        <span class="badge bg-{{ $activity->status == 'planned' ? 'secondary' : ($activity->status == 'in_progress' ? 'warning' : 'success') }}">
                            {{ ucfirst(str_replace('_', ' ', $activity->status)) }}
                        </span>
                    </p>
                    <p>
                        <strong>Dibuat:</strong><br>
                        <small>{{ $activity->created_at->format('d M Y H:i') }}</small>
                    </p>
                    <hr>

                    @if(Auth::check())
                        @if($isRegistered)
                            <div class="alert alert-success" role="alert">
                                <i class="bi bi-check-circle me-1"></i>
                                Anda sudah terdaftar sebagai relawan untuk kegiatan ini!
                            </div>
                        @elseif(!$isRegistrationOpen)
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                @if($activity->status === 'cancelled')
                                    Kegiatan ini telah dibatalkan.
                                @elseif(now() > $activity->end_date)
                                    Pendaftaran ditutup. Kegiatan telah berakhir.
                                @elseif(now() > $activity->start_date)
                                    Pendaftaran ditutup. Kegiatan sedang berlangsung.
                                @elseif($activity->max_volunteers && $activity->volunteers_count >= $activity->max_volunteers)
                                    Pendaftaran ditutup. Kuota relawan sudah penuh.
                                @else
                                    Pendaftaran saat ini tidak tersedia.
                                @endif
                            </div>
                        @else
                            <button class="btn btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#registerModal" style="position: relative; z-index: 10; pointer-events: auto;">
                                <i class="bi bi-person-plus me-1"></i>Daftar Sebagai Relawan
                            </button>
                        @endif
                    @else
                        @if($isRegistrationOpen)
                            <a href="{{ route('login') }}" class="btn btn-primary w-100" style="position: relative; z-index: 10; pointer-events: auto;">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login untuk Daftar
                            </a>
                        @else
                            <div class="alert alert-secondary" role="alert">
                                <i class="bi bi-info-circle me-1"></i>
                                Pendaftaran relawan sudah ditutup.
                            </div>
                        @endif
                    @endif

                    <a href="{{ route('tourist.activities.index') }}" class="btn btn-outline-secondary btn-sm w-100 mt-2" style="position: relative; z-index: 10; pointer-events: auto;">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Kegiatan
                    </a>

                    @if($activity->destination && $activity->destination->latitude && $activity->destination->longitude)
                        <div class="dropdown mt-2">
                            <button class="btn btn-outline-success btn-sm w-100 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-geo-alt me-1"></i>Petunjuk Arah
                            </button>
                            <ul class="dropdown-menu w-100 shadow">
                                <li>
                                    <a class="dropdown-item" href="https://www.google.com/maps/dir/?api=1&destination={{ $activity->destination->latitude }},{{ $activity->destination->longitude }}&destination_place_id={{ urlencode($activity->destination->name) }}" target="_blank">
                                        <i class="bi bi-google me-2 text-primary"></i> Google Maps
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="https://waze.com/ul?ll={{ $activity->destination->latitude }},{{ $activity->destination->longitude }}&navigate=yes" target="_blank">
                                        <i class="bi bi-car-front me-2 text-info"></i> Waze
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if(Auth::check() && !$isRegistered)
<!-- Volunteer Registration Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" style="pointer-events: auto;">
    <div class="modal-dialog" style="pointer-events: auto;">
        <div class="modal-content" style="pointer-events: auto;">
            <div class="modal-header">
                <h5 class="modal-title">Daftar Sebagai Relawan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="pointer-events: auto;"></button>
            </div>
            <form action="{{ route('tourist.activities.register', $activity) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>{{ Auth::user()->name }}</strong></label>
                        <p class="text-muted">{{ Auth::user()->email }}</p>
                    </div>

                    <div class="mb-3">
                        <label for="motivation" class="form-label">Motivasi (Opsional)</label>
                        <textarea class="form-control" id="motivation" name="motivation" rows="4" placeholder="Jelaskan mengapa Anda ingin menjadi relawan untuk kegiatan ini..." style="pointer-events: auto;"></textarea>
                        <small class="text-muted">Maksimal 500 karakter</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="pointer-events: auto;">Batal</button>
                    <button type="submit" class="btn btn-success" style="pointer-events: auto;">
                        <i class="bi bi-check me-1"></i>Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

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
    
    .modal,
    .modal-dialog,
    .modal-content,
    .modal-body,
    .modal-footer,
    .form-control,
    textarea {
        pointer-events: auto !important;
    }
</style>
@endpush
@endsection
