@extends('layouts.admin')

@section('title', 'Edit Tour Spot')
@section('page-title', 'Edit Spot: ' . $spot->name)

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
<style>
    .panorama-preview-container {
        width: 100%;
        height: 400px;
        background-color: #000;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border);
    }
</style>
@endpush

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Edit Spot: {{ $spot->name }}</h5>
        <a href="{{ route('admin.virtual-tours.spots.index', $virtualTour->id) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Spot
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.virtual-tours.spots.update', [$virtualTour->id, $spot->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Preview 360° Saat Ini</label>
                        <div id="panorama-edit-viewer" class="panorama-preview-container mb-2"></div>
                        <p class="small text-muted"><i class="bi bi-info-circle me-1"></i>Klik dan geser pada gambar di atas untuk melihat tampilan 360°.</p>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Nama Spot <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $spot->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="order" class="form-label fw-bold">Urutan Tampilan <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $spot->order) }}" min="0" required>
                        @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $spot->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="panorama_image" class="form-label fw-bold">Ganti Gambar Panorama (360°)</label>
                        <input type="file" class="form-control @error('panorama_image') is-invalid @enderror" id="panorama_image" name="panorama_image" accept="image/*" onchange="previewPanorama(this)">
                        <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengubah. Gunakan gambar equirectangular (rasio 2:1) untuk hasil terbaik.</small>
                        @error('panorama_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light border-0">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3"><i class="bi bi-gear-fill me-2 text-primary"></i>Pengaturan Lanjut</h6>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Posisi Kamera Awal (Yaw)</label>
                                <input type="number" step="0.1" class="form-control form-control-sm" name="position_y" value="{{ old('position_y', $spot->position_y ?? 0) }}" placeholder="Derajat (-180 sampai 180)">
                                <small class="text-muted" style="font-size: 0.7rem;">Sudut putar horizontal awal.</small>
                            </div>

                            <hr>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Simpan Perubahan
                                </button>
                                <a href="{{ route('admin.virtual-tours.spots.index', $virtualTour->id) }}" class="btn btn-light">Batal</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
<script>
    let editViewer = pannellum.viewer('panorama-edit-viewer', {
        "type": "equirectangular",
        "panorama": "{{ asset('storage/' . $spot->panorama_image) }}",
        "autoLoad": true,
        "autoRotate": -1,
        "yaw": {{ $spot->position_y ?? 0 }}
    });

    function previewPanorama(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (editViewer) {
                    editViewer.destroy();
                }
                editViewer = pannellum.viewer('panorama-edit-viewer', {
                    "type": "equirectangular",
                    "panorama": e.target.result,
                    "autoLoad": true,
                    "autoRotate": -1
                });
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
