@extends('layouts.app')

@section('title', '3D Interactive Map')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
#map {
    height: 600px;
    width: 100%;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.destination-popup h6 {
    margin-bottom: 0.5rem;
    color: var(--primary-color);
}

.destination-popup img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 6px;
    margin-bottom: 0.5rem;
}

.leaflet-popup-content {
    margin: 10px;
    width: 250px !important;
}

.map-legend {
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}

.legend-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: var(--primary-color);
    color: white;
}
</style>
@endpush

@section('content')
<section class="hero-section" style="padding: 60px 0;">
    <div class="container hero-content">
        <div class="text-center">
            <h1 class="display-5 fw-bold mb-3">Peta Interaktif 3D</h1>
            <p class="lead mb-0">Jelajahi lokasi destinasi wisata di Pantai Carocok Painan</p>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div id="map"></div>
            </div>
            
            <div class="col-lg-3">
                <div class="map-legend">
                    <h5 class="mb-3">Legenda Peta</h5>
                    <div class="legend-item">
                        <div class="legend-icon">
                            <i class="bi bi-pin-map-fill"></i>
                        </div>
                        <span>Destinasi Wisata</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-icon" style="background-color: #52B788;">
                            <i class="bi bi-camera-video-fill"></i>
                        </div>
                        <span>Virtual Tour Available</span>
                    </div>
                    <hr>
                    <h6 class="mb-2">Total Destinasi</h6>
                    <h3 class="text-primary mb-0">{{ $destinations->count() }}</h3>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h6 class="mb-0">Daftar Destinasi</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush" style="max-height: 350px; overflow-y: auto;">
                            @foreach($destinations as $destination)
                                <a href="#" 
                                   class="list-group-item list-group-item-action destination-item" 
                                   data-lat="{{ $destination->latitude }}" 
                                   data-lng="{{ $destination->longitude }}"
                                   data-name="{{ $destination->name }}">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-pin-map text-primary me-2"></i>
                                        <div>
                                            <div class="fw-bold small">{{ $destination->name }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                {{ $destination->location }}
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Map
    const map = L.map('map').setView([-1.3447, 100.5625], 13);

    // Add Tile Layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(map);

    // Custom Icon
    const customIcon = L.divIcon({
        html: '<div style="background-color: var(--primary-color); width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"><i class="bi bi-pin-map-fill text-white"></i></div>',
        className: 'custom-marker',
        iconSize: [35, 35],
        iconAnchor: [17, 35],
        popupAnchor: [0, -35]
    });

    // PERBAIKAN: Gunakan tag PHP standar. 
    // VS Code akan mengabaikan blok PHP ini sehingga tidak dianggap sebagai Decorator (@) atau Assertion (!)
    const destinations = <?php echo json_encode($destinations); ?>;
    const markers = [];

    if (Array.isArray(destinations)) {
        destinations.forEach(destination => {
            // Cek apakah koordinat valid
            if (destination.latitude && destination.longitude) {
                const marker = L.marker([destination.latitude, destination.longitude], { icon: customIcon })
                    .addTo(map);
                
                // Setup gambar thumbnail (fallback jika kosong)
                const imagePath = destination.thumbnail 
                    ? `/storage/${destination.thumbnail}` 
                    : 'https://via.placeholder.com/300x150?text=No+Image';

                // Setup deskripsi singkat
                const shortDesc = destination.description 
                    ? (destination.description.length > 100 ? destination.description.substring(0, 100) + '...' : destination.description)
                    : '';

                const popupContent = `
                    <div class="destination-popup">
                        <img src="${imagePath}" alt="${destination.name}" onerror="this.src='https://via.placeholder.com/300x150?text=Image+Error'">
                        <h6 class="fw-bold">${destination.name}</h6>
                        <p class="small text-muted mb-2"><i class="bi bi-geo-alt me-1"></i>${destination.location || ''}</p>
                        <div class="d-grid gap-2">
                            <a href="/destinations/${destination.slug}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i> Detail Wisata
                            </a>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-success w-100 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-geo-alt me-1"></i> Petunjuk Arah
                                </button>
                                <ul class="dropdown-menu shadow">
                                    <li>
                                        <a class="dropdown-item" href="https://www.google.com/maps/dir/?api=1&destination=${destination.latitude},${destination.longitude}&destination_place_id=${encodeURIComponent(destination.name)}" target="_blank">
                                            <i class="bi bi-google me-2"></i> Google Maps
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="https://waze.com/ul?ll=${destination.latitude},${destination.longitude}&navigate=yes" target="_blank">
                                            <i class="bi bi-car-front me-2"></i> Waze
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                `;
                
                marker.bindPopup(popupContent);
                markers.push({ marker, destination });
            }
        });
    }

    // Click on destination list handler
    document.querySelectorAll('.destination-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const lat = parseFloat(this.dataset.lat);
            const lng = parseFloat(this.dataset.lng);
            const name = this.dataset.name;
            
            if (!isNaN(lat) && !isNaN(lng)) {
                map.setView([lat, lng], 16);
                
                const markerObj = markers.find(m => m.destination.name === name);
                if (markerObj) {
                    // Beri sedikit delay agar animasi map selesai sebelum popup muncul
                    setTimeout(() => {
                        markerObj.marker.openPopup();
                    }, 300);
                }
            }
        });
    });

    // Fit bounds to show all markers
    if (markers.length > 0) {
        const group = new L.featureGroup(markers.map(m => m.marker));
        map.fitBounds(group.getBounds().pad(0.1));
    }
});
</script>
@endpush