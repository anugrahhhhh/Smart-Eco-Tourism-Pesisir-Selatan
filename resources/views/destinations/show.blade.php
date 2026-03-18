@extends('layouts.app')

@section('title', $destination->name)

@section('content')
<!-- Hero Section -->
<section class="position-relative" style="height: 400px; overflow: hidden;">
    @if($destination->thumbnail)
        <img src="{{ asset('storage/' . $destination->thumbnail) }}" 
             class="w-100 h-100 object-fit-cover" 
             alt="{{ $destination->name }}">
    @else
        <div class="w-100 h-100 bg-secondary d-flex align-items-center justify-content-center">
            <i class="bi bi-image text-white" style="font-size: 5rem;"></i>
        </div>
    @endif
    <div class="position-absolute top-0 start-0 w-100 h-100" 
         style="background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));"></div>
    <div class="position-absolute bottom-0 start-0 w-100 text-white p-5">
        <div class="container">
            <h1 class="display-4 fw-bold mb-2">{{ $destination->name }}</h1>
            <p class="lead mb-0">
                <i class="bi bi-geo-alt me-2"></i>
                {{ $destination->location }}
            </p>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="mb-3">Tentang Destinasi</h3>
                        <p class="text-muted">{{ $destination->description }}</p>
                        
                        @if($destination->full_description)
                            <hr class="my-4">
                            <div class="mt-4">
                                {!! nl2br(e($destination->full_description)) !!}
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Tourism Events -->
                @if($destination->tourismEvents->count() > 0)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="bi bi-calendar-event me-2"></i>
                                Event & Aktivitas
                            </h4>
                        </div>
                        <div class="card-body">
                            @php
                                $upcomingEvents = $destination->tourismEvents->where('status', 'planning')->where('start_date', '>=', now())->sortBy('start_date');
                                $ongoingEvents = $destination->tourismEvents->where('status', 'ongoing');
                            @endphp
                            
                            @if($ongoingEvents->count() > 0)
                                <div class="mb-4">
                                    <h6 class="text-success mb-3">
                                        <i class="bi bi-play-circle me-2"></i>
                                        Event Sedang Berlangsung
                                    </h6>
                                    @foreach($ongoingEvents as $event)
                                        <a href="{{ route('tourist.events.show', $event) }}" class="text-decoration-none" style="pointer-events: auto; display: block;">
                                            <div class="border border-3 border-success rounded-3 p-3 mb-3" style="background-color: #f0f9f7; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#d1e7dd'; this.style.transform='translateX(5px)';" onmouseout="this.style.backgroundColor='#f0f9f7'; this.style.transform='translateX(0)'">
                                                <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1">{{ $event->title }}</h6>
                                                    <small class="text-muted d-block">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $event->start_date->format('d M Y, H:i') }} - {{ $event->end_date->format('H:i') }}
                                                    </small>
                                                    @if($event->location)
                                                        <small class="text-muted d-block">
                                                            <i class="bi bi-geo-alt me-1"></i>
                                                            {{ $event->location }}
                                                        </small>
                                                    @endif
                                                </div>
                                                <span class="badge bg-success">Berlangsung</span>
                                            </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                            
                            @if($upcomingEvents->count() > 0)
                                <div>
                                    <h6 class="text-primary mb-3">
                                        <i class="bi bi-calendar-plus me-2"></i>
                                        Event Mendatang
                                    </h6>
                                    @foreach($upcomingEvents->take(5) as $event)
                                        <a href="{{ route('tourist.events.show', $event) }}" class="text-decoration-none" style="pointer-events: auto; display: block;">
                                            <div class="border border-3 border-primary rounded-3 p-3 mb-3" style="background-color: #f0f7ff; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#cfe2ff'; this.style.transform='translateX(5px)';" onmouseout="this.style.backgroundColor='#f0f7ff'; this.style.transform='translateX(0)'">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1">{{ $event->title }}</h6>
                                                    <small class="text-muted d-block">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $event->start_date->format('d M Y, H:i') }} - {{ $event->end_date->format('H:i') }}
                                                    </small>
                                                    @if($event->location)
                                                        <small class="text-muted d-block">
                                                            <i class="bi bi-geo-alt me-1"></i>
                                                            {{ $event->location }}
                                                        </small>
                                                    @endif
                                                    @if($event->expected_participants)
                                                        <small class="text-muted d-block">
                                                            <i class="bi bi-people me-1"></i>
                                                            Peserta Diharapkan: {{ $event->expected_participants }}
                                                        </small>
                                                    @endif
                                                </div>
                                                <span class="badge bg-primary">Akan Datang</span>
                                            </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
                
                <!-- Virtual Tours -->
                @if($destination->virtualTours->count() > 0)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="bi bi-camera-video me-2"></i>
                                Virtual Tours
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                @foreach($destination->virtualTours as $tour)
                                    <div class="col-md-6">
                                        <div class="card h-100">
                                            @if($tour->thumbnail)
                                                <img src="{{ asset('storage/' . $tour->thumbnail) }}" 
                                                     class="card-img-top" 
                                                     style="height: 150px; object-fit: cover;"
                                                     alt="{{ $tour->name }}">
                                            @endif
                                            <div class="card-body">
                                                <h6 class="card-title">{{ $tour->name }}</h6>
                                                <p class="card-text small">{{ Str::limit($tour->description, 80) }}</p>
                                                <div class="d-flex justify-content-between small text-muted mb-2">
                                                    <span>
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $tour->duration }} min
                                                    </span>
                                                    <span class="badge bg-secondary">{{ $tour->difficulty }}</span>
                                                </div>
                                                <a href="{{ route('virtual-tours.show', $tour->slug) }}" 
                                                   class="btn btn-primary btn-sm w-100">
                                                    <i class="bi bi-play-circle me-1"></i>
                                                    Mulai Tour
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
                
                <!-- Conservation Activities -->
                @if($destination->conservationActivities->count() > 0)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="bi bi-leaf me-2"></i>
                                Kegiatan Konservasi
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                @foreach($destination->conservationActivities->take(6) as $activity)
                                    <div class="col-md-6">
                                        <a href="{{ route('tourist.activities.show', $activity) }}" class="text-decoration-none" style="pointer-events: auto; display: block;">
                                            <div class="border border-3 border-info rounded-3 p-3 mb-0" style="background-color: #e7f5f7; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#cfe2ff'; this.style.transform='translateX(5px)';" onmouseout="this.style.backgroundColor='#e7f5f7'; this.style.transform='translateX(0)'">
                                                <div>
                                                    <h6 class="mb-2">{{ $activity->title }}</h6>
                                                    <p class="small text-muted mb-2">{{ Str::limit($activity->description, 100) }}</p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small class="text-muted">
                                                            <i class="bi bi-calendar me-1"></i>
                                                            {{ $activity->created_at->format('d M Y') }}
                                                        </small>
                                                        @if($activity->status)
                                                            <span class="badge bg-info small">{{ ucfirst($activity->status) }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Environmental Reports -->
                @if($destination->reports->count() > 0)
                    <div class="card mb-4" id="reports">
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="bi bi-file-earmark-text me-2"></i>
                                Laporan Lingkungan
                            </h4>
                        </div>
                        <div class="card-body">
                            @php
                                $reports = $destination->reports->where('status', '!=', 'rejected')->sortByDesc('reported_at');
                            @endphp
                            @if($reports->count() > 0)
                                @foreach($reports->take(5) as $report)
                                    <a href="{{ route('tourist.reports.show', $report) }}" class="text-decoration-none" style="pointer-events: auto;">
                                        <div class="alert alert-warning-light border-start ps-3 mb-3 h-100" style="cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#fef3c7'; this.style.transform='translateX(5px)';" onmouseout="this.style.backgroundColor=''; this.style.transform='translateX(0)';">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                <h6 class="mb-1 d-flex align-items-center gap-2">
                                                    @switch($report->report_type)
                                                        @case('pollution')
                                                            <i class="bi bi-exclamation-circle text-danger"></i>Polusi
                                                            @break
                                                        @case('wildlife_damage')
                                                            <i class="bi bi-exclamation-circle text-warning"></i>Kerusakan Satwa Liar
                                                            @break
                                                        @case('vegetation_loss')
                                                            <i class="bi bi-exclamation-circle text-info"></i>Kehilangan Vegetasi
                                                            @break
                                                        @case('natural_disaster')
                                                            <i class="bi bi-exclamation-triangle text-danger"></i>Bencana Alam
                                                            @break
                                                        @default
                                                            <i class="bi bi-info-circle"></i>Laporan Lainnya
                                                    @endswitch
                                                </h6>
                                                <p class="small text-muted mb-2">{{ $report->description }}</p>
                                                <small class="text-muted d-block">
                                                    <i class="bi bi-calendar me-1"></i>
                                                    Dilaporkan: {{ $report->reported_at->format('d M Y H:i') }}
                                                </small>
                                                @if($report->impact)
                                                    <small class="text-muted d-block">
                                                        <i class="bi bi-lightning-fill me-1"></i>
                                                        Dampak: {{ $report->impact }}
                                                    </small>
                                                @endif
                                            </div>
                                            <div class="text-end">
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
                                                @switch($report->status)
                                                    @case('pending')
                                                        <div class="small mt-2"><i class="bi bi-hourglass-split me-1"></i>Menunggu</div>
                                                        @break
                                                    @case('in_progress')
                                                        <div class="small mt-2"><i class="bi bi-arrow-repeat me-1"></i>Proses</div>
                                                        @break
                                                    @case('resolved')
                                                        <div class="small mt-2 text-success"><i class="bi bi-check-circle me-1"></i>Selesai</div>
                                                        @break
                                                @endswitch
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                @if($reports->count() > 5)
                                    <p class="small text-muted text-center">
                                        dan {{ $reports->count() - 5 }} laporan lainnya
                                    </p>
                                @endif
                            @else
                                <p class="text-muted mb-0">Tidak ada laporan untuk destinasi ini.</p>
                            @endif
                        </div>
                    </div>
                @endif
                
                <!-- 3D Assets -->
                @if($destination->assets->count() > 0)
                    <div class="card">
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="bi bi-box me-2"></i>
                                3D Assets & Media
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                @foreach($destination->assets as $asset)
                                    <div class="col-md-4">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                @if($asset->type == 'model_3d')
                                                    <i class="bi bi-box-seam text-primary" style="font-size: 2.5rem;"></i>
                                                @elseif($asset->type == 'panorama_360')
                                                    <i class="bi bi-badge-vr text-success" style="font-size: 2.5rem;"></i>
                                                @elseif($asset->type == 'texture')
                                                    <i class="bi bi-image text-warning" style="font-size: 2.5rem;"></i>
                                                @else
                                                    <i class="bi bi-music-note text-info" style="font-size: 2.5rem;"></i>
                                                @endif
                                                <h6 class="mt-3 mb-1">{{ $asset->name }}</h6>
                                                <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $asset->type)) }}</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-6">
                <!-- Info Card -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Informasi Destinasi</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="small text-muted mb-1">Lokasi</label>
                            <p class="mb-0">
                                <i class="bi bi-geo-alt text-primary me-2"></i>
                                {{ $destination->location }}
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted mb-1">Koordinat</label>
                            <p class="mb-0 small">
                                <i class="bi bi-compass text-primary me-2"></i>
                                {{ $destination->latitude }}, {{ $destination->longitude }}
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted mb-1">Total Kunjungan</label>
                            <p class="mb-0">
                                <i class="bi bi-eye text-primary me-2"></i>
                                {{ $destination->view_count }} views
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted mb-1">Status</label>
                            <p class="mb-0">
                                <span class="badge bg-success">
                                    {{ ucfirst($destination->status) }}
                                </span>
                            </p>
                        </div>
                        <hr>
                        <a href="{{ route('map.index') }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="bi bi-map me-2"></i>
                            Lihat di Peta
                        </a>
                        <div class="dropdown">
                            <button class="btn btn-outline-success w-100 mb-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-geo-alt me-2"></i>
                                Petunjuk Arah
                            </button>
                            <ul class="dropdown-menu w-100 shadow">
                                <li>
                                    <a class="dropdown-item" href="https://www.google.com/maps/dir/?api=1&destination={{ $destination->latitude }},{{ $destination->longitude }}&destination_place_id={{ urlencode($destination->name) }}" target="_blank">
                                        <i class="bi bi-google me-2 text-primary"></i> Google Maps
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="https://waze.com/ul?ll={{ $destination->latitude }},{{ $destination->longitude }}&navigate=yes" target="_blank">
                                        <i class="bi bi-car-front me-2 text-info"></i> Waze
                                    </a>
                                </li>
                            </ul>
                        </div>
                        @if($destination->virtualTours->count() > 0)
                            <a href="{{ route('virtual-tours.show', $destination->virtualTours->first()->slug) }}" 
                               class="btn btn-primary w-100">
                                <i class="bi bi-camera-video me-2"></i>
                                Mulai Virtual Tour
                            </a>
                        @endif
                    </div>
                </div>
                
                <!-- Share Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Bagikan</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary btn-sm" onclick="shareDestination('facebook')">
                                <i class="bi bi-facebook me-2"></i>
                                Facebook
                            </button>
                            <button class="btn btn-outline-info btn-sm" onclick="shareDestination('twitter')">
                                <i class="bi bi-twitter me-2"></i>
                                Twitter
                            </button>
                            <button class="btn btn-outline-success btn-sm" onclick="shareDestination('whatsapp')">
                                <i class="bi bi-whatsapp me-2"></i>
                                WhatsApp
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="copyLink()">
                                <i class="bi bi-link-45deg me-2"></i>
                                Copy Link
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function shareDestination(platform) {
    const url = window.location.href;
    const text = '{{ $destination->name }} - Smart Eco-Tourism VR';
    
    let shareUrl = '';
    
    switch(platform) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`;
            break;
        case 'whatsapp':
            shareUrl = `https://wa.me/?text=${encodeURIComponent(text + ' ' + url)}`;
            break;
    }
    
    if(shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400');
    }
}

function copyLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        alert('Link berhasil disalin!');
    });
}
</script>
@endpush