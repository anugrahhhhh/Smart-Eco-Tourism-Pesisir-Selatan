@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>{{ $event->title }}</h1>
            <p class="text-muted text-lg">
                <i class="bi bi-geo-alt me-2"></i>{{ $event->destination?->name ?? 'No Destination' }}
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-{{ $event->status == 'planning' ? 'info' : ($event->status == 'ongoing' ? 'warning' : 'success') }} p-2">
                {{ ucfirst($event->status) }}
            </span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Deskripsi</h5>
                    <p>{{ $event->description }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Detail Event</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Tanggal Mulai:</strong><br>{{ $event->start_date->format('d M Y H:i') }}</p>
                            <p><strong>Tanggal Berakhir:</strong><br>{{ $event->end_date->format('d M Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Lokasi:</strong><br>{{ $event->location ?? '-' }}</p>
                            <p><strong>Peserta Diharapkan:</strong><br>{{ $event->expected_participants ?? '-' }} orang</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Informasi</h5>
                    <p>
                        <strong>Peserta Terdaftar:</strong><br>
                        {{ $participantCount }} orang
                    </p>
                    <p>
                        <strong>Dibuat:</strong><br>
                        <small>{{ $event->created_at->format('d M Y H:i') }}</small>
                    </p>
                    <hr>

                    @if(Auth::check())
                        @if($isRegistered)
                            <div class="alert alert-success" role="alert">
                                <i class="bi bi-check-circle me-1"></i>
                                Anda sudah terdaftar sebagai peserta event ini!
                            </div>
                        @elseif(!$isRegistrationOpen)
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                @if($event->status === 'cancelled')
                                    Event ini telah dibatalkan.
                                @elseif(now() > $event->end_date)
                                    Pendaftaran ditutup. Event telah berakhir.
                                @elseif(now() > $event->start_date)
                                    Pendaftaran ditutup. Event sedang berlangsung.
                                @elseif($event->expected_participants && $participantCount >= $event->expected_participants)
                                    Pendaftaran ditutup. Kuota peserta sudah penuh.
                                @else
                                    Pendaftaran saat ini tidak tersedia.
                                @endif
                            </div>
                        @else
                            <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#registerModal" style="position: relative; z-index: 10; pointer-events: auto;">
                                <i class="bi bi-person-plus me-1"></i>Daftar Sebagai Peserta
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
                                Pendaftaran pendaftaran sudah ditutup.
                            </div>
                        @endif
                    @endif

                    <a href="{{ route('tourist.events.index') }}" class="btn btn-outline-secondary btn-sm w-100 mt-2" style="position: relative; z-index: 10; pointer-events: auto;">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Event
                    </a>

                    @if($event->destination && $event->destination->latitude && $event->destination->longitude)
                        <div class="dropdown mt-2">
                            <button class="btn btn-outline-success btn-sm w-100 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-geo-alt me-1"></i>Petunjuk Arah
                            </button>
                            <ul class="dropdown-menu w-100 shadow">
                                <li>
                                    <a class="dropdown-item" href="https://www.google.com/maps/dir/?api=1&destination={{ $event->destination->latitude }},{{ $event->destination->longitude }}&destination_place_id={{ urlencode($event->destination->name) }}" target="_blank">
                                        <i class="bi bi-google me-2 text-primary"></i> Google Maps
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="https://waze.com/ul?ll={{ $event->destination->latitude }},{{ $event->destination->longitude }}&navigate=yes" target="_blank">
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
<!-- Event Registration Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" style="pointer-events: auto;">
    <div class="modal-dialog" style="pointer-events: auto;">
        <div class="modal-content" style="pointer-events: auto;">
            <div class="modal-header">
                <h5 class="modal-title">Daftar Sebagai Peserta Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="pointer-events: auto;"></button>
            </div>
            <form action="{{ route('tourist.events.register', $event) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>{{ Auth::user()->name }}</strong></label>
                        <p class="text-muted">{{ Auth::user()->email }}</p>
                    </div>

                    <p class="text-muted">
                        <i class="bi bi-calendar me-1"></i>
                        <strong>{{ $event->start_date->format('d M Y H:i') }}</strong>
                    </p>
                    <p class="text-muted">
                        <i class="bi bi-geo-alt me-1"></i>
                        <strong>{{ $event->location ?? 'Lokasi tidak ditentukan' }}</strong>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="pointer-events: auto;">Batal</button>
                    <button type="submit" class="btn btn-primary" style="pointer-events: auto;">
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
    .modal-footer {
        pointer-events: auto !important;
    }
</style>
@endpush
@endsection
