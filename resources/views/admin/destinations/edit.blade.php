@extends('layouts.admin')

@section('title', 'Edit Destination')
@section('page-title', 'Edit Destination')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .map-container {
        position: relative;
        width: 100%;
        height: 450px;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid var(--border);
        box-shadow: var(--shadow-sm);
        margin-bottom: 15px;
        z-index: 1;
    }
    #map-selector {
        width: 100%;
        height: 100%;
    }
    .map-hint {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-top: 5px;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('admin.destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold">Destination Name <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $destination->name) }}" 
                               placeholder="Masukkan nama destinasi"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="stakeholder_id" class="form-label fw-bold">Assign Stakeholder</label>
                        <select class="form-select @error('stakeholder_id') is-invalid @enderror" 
                                id="stakeholder_id" 
                                name="stakeholder_id">
                            <option value="">-- No Stakeholder --</option>
                            @foreach($stakeholders as $stakeholder)
                                <option value="{{ $stakeholder->id }}" {{ old('stakeholder_id', $destination->stakeholder_id) == $stakeholder->id ? 'selected' : '' }}>
                                    {{ $stakeholder->name }} ({{ $stakeholder->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('stakeholder_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Pilih stakeholder yang bertanggung jawab atas destinasi ini agar mereka dapat mengelolanya.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Update Lokasi di Peta <span class="text-primary small">(Klik pada peta untuk mengubah koordinat secara presisi)</span></label>
                        <div class="map-container">
                            <div id="map-selector"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="alert alert-info py-2 small mb-0 flex-grow-1 me-2">
                                <i class="bi bi-info-circle me-2"></i>
                                Klik pada titik baru atau geser marker untuk mengubah lokasi destinasi ini.
                            </div>
                            <a href="https://www.google.com/maps/search/{{ $destination->latitude }},{{ $destination->longitude }}" target="_blank" id="btn-google-maps" class="btn btn-sm btn-outline-primary shadow-sm">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Buka Google Maps
                            </a>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="location" class="form-label fw-bold">Alamat / Lokasi <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" 
                                   class="form-control @error('location') is-invalid @enderror" 
                                   id="location" 
                                   name="location" 
                                   value="{{ old('location', $destination->location) }}" 
                                   placeholder="Contoh: Painan, Pesisir Selatan"
                                   required>
                        </div>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="latitude" class="form-label fw-bold text-primary">Latitude <span class="text-danger">*</span></label>
                            <input type="number" 
                                   step="any"
                                   class="form-control @error('latitude') is-invalid @enderror" 
                                   id="latitude" 
                                   name="latitude" 
                                   value="{{ old('latitude', $destination->latitude) }}" 
                                   required>
                            @error('latitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <label for="longitude" class="form-label fw-bold text-primary">Longitude <span class="text-danger">*</span></label>
                            <input type="number" 
                                   step="any"
                                   class="form-control @error('longitude') is-invalid @enderror" 
                                   id="longitude" 
                                   name="longitude" 
                                   value="{{ old('longitude', $destination->longitude) }}" 
                                   required>
                            @error('longitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Short Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="3" 
                                  required>{{ old('description', $destination->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="full_description" class="form-label">Full Description</label>
                        <textarea class="form-control @error('full_description') is-invalid @enderror" 
                                  id="full_description" 
                                  name="full_description" 
                                  rows="6">{{ old('full_description', $destination->full_description) }}</textarea>
                        @error('full_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="thumbnail" class="form-label">Thumbnail Image</label>
                        @if($destination->thumbnail)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $destination->thumbnail) }}" 
                                     class="img-thumbnail" 
                                     style="max-width: 200px;"
                                     alt="Current thumbnail">
                                <p class="text-muted small mt-1">Current thumbnail</p>
                            </div>
                        @endif
                        <input type="file" 
                               class="form-control @error('thumbnail') is-invalid @enderror" 
                               id="thumbnail" 
                               name="thumbnail"
                               accept="image/*">
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Leave empty to keep current thumbnail</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" 
                                name="status" 
                                required>
                            <option value="active" {{ old('status', $destination->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $destination->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>
                            Update Destination
                        </button>
                        <a href="{{ route('admin.destinations.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Destination Info
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th width="120">Created:</th>
                        <td>{{ $destination->created_at->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Last Updated:</th>
                        <td>{{ $destination->updated_at->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Total Views:</th>
                        <td>{{ $destination->view_count }}</td>
                    </tr>
                    <tr>
                        <th>Slug:</th>
                        <td><code>{{ $destination->slug }}</code></td>
                    </tr>
                </table>
                
                <hr>
                
                <a href="{{ route('destinations.show', $destination->slug) }}" 
                   class="btn btn-outline-primary btn-sm w-100" 
                   target="_blank">
                    <i class="bi bi-eye me-2"></i>
                    View on Website
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const btnGoogleMaps = document.getElementById('btn-google-maps');

    // Initial coordinates
    let lat = parseFloat(latInput.value) || -1.3526686;
    let lng = parseFloat(lngInput.value) || 100.5691563;

    // Initialize Map
    const map = L.map('map-selector').setView([lat, lng], 15);

    // Add Tile Layer (OpenStreetMap)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Add Draggable Marker
    const marker = L.marker([lat, lng], {
        draggable: true
    }).addTo(map);

    // Function to update inputs and external links
    function updateCoordinates(newLat, newLng) {
        latInput.value = newLat.toFixed(8);
        lngInput.value = newLng.toFixed(8);
        
        if (btnGoogleMaps) {
            btnGoogleMaps.href = `https://www.google.com/maps/search/${newLat},${newLng}`;
        }
    }

    // Event: Marker dragged
    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        updateCoordinates(position.lat, position.lng);
    });

    // Event: Map clicked
    map.on('click', function(e) {
        const newLat = e.latlng.lat;
        const newLng = e.latlng.lng;
        marker.setLatLng([newLat, newLng]);
        updateCoordinates(newLat, newLng);
    });

    // Event: Manual input changed
    function handleManualInput() {
        const newLat = parseFloat(latInput.value);
        const newLng = parseFloat(lngInput.value);
        
        if (!isNaN(newLat) && !isNaN(newLng)) {
            const newPos = [newLat, newLng];
            marker.setLatLng(newPos);
            map.setView(newPos);
            
            if (btnGoogleMaps) {
                btnGoogleMaps.href = `https://www.google.com/maps/search/${newLat},${newLng}`;
            }
        }
    }

    latInput.addEventListener('input', handleManualInput);
    lngInput.addEventListener('input', handleManualInput);
    
    // Fix map rendering issues in modal/tabs if any
    setTimeout(() => {
        map.invalidateSize();
    }, 100);
});
</script>
@endpush