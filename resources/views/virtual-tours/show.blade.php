@extends('layouts.app')

@section('title', $tour->name)

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
<style>
.vr-container {
    position: relative;
    width: 100%;
    height: 650px;
    background-color: #000;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

#panorama-viewer {
    width: 100%;
    height: 100%;
}

/* Custom Pannellum Styling */
.pnlm-control-bar {
    background: rgba(255, 255, 255, 0.9) !important;
    border-radius: 8px !important;
    margin: 10px !important;
}
.pnlm-zoom-controls .pnlm-zoom-in, .pnlm-zoom-controls .pnlm-zoom-out, .pnlm-fullscreen-toggle-button {
    color: var(--primary-color) !important;
}

.vr-overlay-controls {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 100;
    display: flex;
    gap: 15px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    padding: 12px 25px;
    border-radius: 50px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
}

.vr-overlay-controls button {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    border: none;
    background-color: var(--primary-color);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.vr-overlay-controls button:hover {
    background-color: var(--secondary-color);
    transform: translateY(-3px) scale(1.1);
}

.vr-overlay-controls button:disabled {
    background-color: #e5e7eb;
    color: #9ca3af;
    cursor: not-allowed;
    transform: none;
}

.spot-info-panel {
    position: absolute;
    top: 25px;
    left: 25px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 15px;
    z-index: 100;
    max-width: 350px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    border-left: 5px solid var(--primary-color);
    transition: all 0.5s ease;
}

.tour-navigation-list {
    position: absolute;
    top: 25px;
    right: 25px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    padding: 15px;
    border-radius: 15px;
    z-index: 100;
    width: 260px;
    max-height: 450px;
    overflow-y: auto;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
}

.nav-item-card {
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 1px solid #f3f4f6;
    background: white;
}

.nav-item-card:hover {
    border-color: var(--primary-color);
    transform: scale(1.02);
}

.nav-item-card.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.nav-item-card.active .text-muted {
    color: rgba(255,255,255,0.8) !important;
}
</style>
@endpush

@section('content')
<!-- Tour Header -->
<section class="py-5" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{ route('virtual-tours.index') }}">Virtual Tours</a></li>
                <li class="breadcrumb-item active">{{ $tour->name }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="display-5 fw-bold text-dark mb-1">{{ $tour->name }}</h1>
                <p class="lead text-muted mb-0">
                    <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                    {{ $tour->destination->name }}
                </p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary" onclick="shareTour()">
                    <i class="bi bi-share me-2"></i>Bagikan
                </button>
                <a href="{{ route('virtual-tours.index') }}" class="btn btn-primary shadow-sm">
                    <i class="bi bi-grid-fill me-2"></i>Lihat Tour Lain
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Advanced VR Viewer -->
<section class="py-4 bg-white">
    <div class="container">
        <div class="vr-container" id="tourContainer">
            <!-- Pannellum Viewer -->
            <div id="panorama-viewer"></div>
            
            <!-- Spot Info Panel -->
            <div class="spot-info-panel" id="spotPanel">
                <h4 id="activeSpotTitle" class="fw-bold mb-2">Memuat...</h4>
                <p id="activeSpotDesc" class="text-muted small mb-0"></p>
            </div>
            
            <!-- Navigation List -->
            <div class="tour-navigation-list d-none d-lg-block">
                <h6 class="fw-bold mb-3 border-bottom pb-2">Destinasi Tour</h6>
                <div id="navItemsContainer"></div>
            </div>
            
            <!-- Controls Overlay -->
            <div class="vr-overlay-controls">
                <button id="btnPrev" title="Sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button id="btnAutoRotate" title="Auto Putar">
                    <i class="bi bi-arrow-repeat"></i>
                </button>
                <button id="btnPlayAudio" title="Mulai Audio">
                    <i class="bi bi-volume-up"></i>
                </button>
                <button id="btnNext" title="Selanjutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Tour Details -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="mb-3">Tentang Virtual Tour</h4>
                        <p>{{ $tour->description }}</p>
                        
                        <hr class="my-4">
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="bi bi-clock text-primary" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2 mb-0">{{ $tour->duration }}</h6>
                                    <small class="text-muted">Minutes</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="bi bi-geo-alt text-warning" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2 mb-0">{{ $tour->tourSpots->count() }}</h6>
                                    <small class="text-muted">Spots</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="bi bi-people text-info" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2 mb-0">{{ $tour->completion_count }}</h6>
                                    <small class="text-muted">Completed</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold">Instruksi Navigasi</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3 d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3">
                                    <i class="bi bi-mouse text-primary"></i>
                                </div>
                                <span><strong>Drag</strong> untuk melihat sekeliling</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3">
                                    <i class="bi bi-arrows-move text-primary"></i>
                                </div>
                                <span><strong>Scroll</strong> untuk zoom in/out</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3">
                                    <i class="bi bi-hand-index text-primary"></i>
                                </div>
                                <span><strong>Klik</strong> hotspot untuk berpindah lokasi</span>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="bg-light p-2 rounded-circle me-3">
                                    <i class="bi bi-badge-vr text-primary"></i>
                                </div>
                                <span><strong>Auto-rotate</strong> untuk putaran otomatis</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
<script>
// Data Initialization
const spots = @json($tour->tourSpots);
let viewer = null;
let currentSpotIndex = 0;
let isAutoRotating = true;
let audio = null;

// Initialize Pannellum
function initViewer() {
    if (spots.length === 0) return;

    viewer = pannellum.viewer('panorama-viewer', {
        "default": {
            "firstScene": "scene_0",
            "author": "Smart Eco-Tourism",
            "autoLoad": true,
            "autoRotate": -2,
            "hfov": 110,
            "compass": true,
            "sceneFadeDuration": 1000,
            "hotSpotDebug": false
        },
        "scenes": generateScenes()
    });

    // Event listener for scene change
    viewer.on('load', () => {
        const sceneId = viewer.getScene();
        const index = parseInt(sceneId.split('_')[1]);
        updateUI(index);
    });

    renderNavItems();
}

// Generate Pannellum Scenes Configuration
function generateScenes() {
    const scenes = {};
    spots.forEach((spot, index) => {
        scenes[`scene_${index}`] = {
            "title": spot.name,
            "panorama": `/storage/${spot.panorama_image}`,
            "hotspots": generateHotspots(index)
        };
    });
    return scenes;
}

// Automatically link spots as hotspots
function generateHotspots(currentIndex) {
    const hotspots = [];
    
    // Link to NEXT spot if exists
    if (currentIndex < spots.length - 1) {
        hotspots.push({
            "pitch": -15,
            "yaw": 0,
            "type": "scene",
            "text": "Ke: " + spots[currentIndex + 1].name,
            "sceneId": `scene_${currentIndex + 1}`
        });
    }

    // Link to PREV spot if exists
    if (currentIndex > 0) {
        hotspots.push({
            "pitch": -15,
            "yaw": 180,
            "type": "scene",
            "text": "Kembali ke: " + spots[currentIndex - 1].name,
            "sceneId": `scene_${currentIndex - 1}`
        });
    }

    return hotspots;
}

// Update UI Elements
function updateUI(index) {
    currentSpotIndex = index;
    const spot = spots[index];
    
    document.getElementById('activeSpotTitle').textContent = spot.name;
    document.getElementById('activeSpotDesc').textContent = spot.description;

    // Update nav items active state
    document.querySelectorAll('.nav-item-card').forEach((card, i) => {
        card.classList.toggle('active', i === index);
    });

    // Update Audio
    if (audio) {
        audio.pause();
        audio = null;
    }
    if (spot.audio_guide) {
        audio = new Audio(`/storage/${spot.audio_guide}`);
        document.getElementById('btnPlayAudio').disabled = false;
        document.getElementById('btnPlayAudio').innerHTML = '<i class="bi bi-volume-up"></i>';
    } else {
        document.getElementById('btnPlayAudio').disabled = true;
    }

    // Update buttons
    document.getElementById('btnPrev').disabled = (index === 0);
    document.getElementById('btnNext').disabled = (index === spots.length - 1);

    // Track completion if it's the last spot
    if (index === spots.length - 1) {
        markAsCompleted();
    }
}

function markAsCompleted() {
    fetch(`/virtual-tours/{{ $tour->id }}/complete`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    }).catch(err => console.error('Error tracking completion:', err));
}

// Render Side Navigation
function renderNavItems() {
    const container = document.getElementById('navItemsContainer');
    if (!container) return;
    container.innerHTML = '';
    
    spots.forEach((spot, index) => {
        const card = document.createElement('div');
        card.className = `nav-item-card ${index === 0 ? 'active' : ''}`;
        card.innerHTML = `
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; font-weight: bold; color: #000; flex-shrink: 0;">
                    ${index + 1}
                </div>
                <div class="overflow-hidden">
                    <div class="fw-bold text-truncate">${spot.name}</div>
                    <div class="small text-muted text-truncate">${spot.description.substring(0, 30)}...</div>
                </div>
            </div>
        `;
        card.onclick = () => viewer.loadScene(`scene_${index}`);
        container.appendChild(card);
    });
}

// Controls Logic
document.getElementById('btnPrev').onclick = () => {
    if (currentSpotIndex > 0) viewer.loadScene(`scene_${currentSpotIndex - 1}`);
};

document.getElementById('btnNext').onclick = () => {
    if (currentSpotIndex < spots.length - 1) viewer.loadScene(`scene_${currentSpotIndex + 1}`);
};

document.getElementById('btnAutoRotate').onclick = function() {
    isAutoRotating = !isAutoRotating;
    if (isAutoRotating) {
        viewer.startAutoRotate(-2);
        this.classList.add('text-primary');
    } else {
        viewer.stopAutoRotate();
        this.classList.remove('text-primary');
    }
};

document.getElementById('btnPlayAudio').onclick = function() {
    if (!audio) return;
    if (audio.paused) {
        audio.play();
        this.innerHTML = '<i class="bi bi-pause-fill"></i>';
    } else {
        audio.pause();
        this.innerHTML = '<i class="bi bi-volume-up"></i>';
    }
};

function shareTour() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $tour->name }}',
            text: 'Cek virtual tour seru ini!',
            url: window.location.href
        });
    } else {
        alert('Link berhasil disalin!');
        navigator.clipboard.writeText(window.location.href);
    }
}

// Initial Load
document.addEventListener('DOMContentLoaded', initViewer);
</script>
@endpush
