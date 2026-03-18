@extends('layouts.admin')

@section('title', 'Add Tour Spot')
@section('page-title', 'Add New Spot for: ' . $virtualTour->name)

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
        display: none;
    }
</style>
@endpush

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Tambah Spot Baru: {{ $virtualTour->name }}</h5>
        <a href="{{ route('admin.virtual-tours.spots.index', $virtualTour->id) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.virtual-tours.spots.store', $virtualTour->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-8">
                    <div id="previewSection" class="mb-4" style="display: none;">
                        <label class="form-label fw-bold">Live Preview 360°</label>
                        <div id="panorama-create-viewer" class="panorama-preview-container mb-2"></div>
                        <p class="small text-muted"><i class="bi bi-check-circle-fill text-success me-1"></i>Gambar panorama berhasil dimuat. Anda bisa memutar gambar untuk mengecek tampilan.</p>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Nama Spot <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Gerbang Utama Pantai" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="order" class="form-label fw-bold">Urutan Tampilan <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $spots_count ?? 0) }}" min="0" required>
                        <small class="text-muted">Menentukan posisi spot ini dalam daftar tour.</small>
                        @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Ceritakan tentang spot ini..." required>{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="panorama_image" class="form-label fw-bold">Gambar Panorama (360°) <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('panorama_image') is-invalid @enderror" id="panorama_image" name="panorama_image" accept="image/*" onchange="previewPanorama(this)" required>
                        <small class="text-muted d-block mt-1">Gunakan gambar resolusi tinggi dengan rasio 2:1 untuk hasil 360° yang sempurna.</small>
                        @error('panorama_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light border-0">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3"><i class="bi bi-info-circle-fill me-2 text-primary"></i>Panduan</h6>
                            <ul class="small text-muted ps-3 mb-4">
                                <li class="mb-2">Pastikan gambar adalah foto panorama 360 derajat asli.</li>
                                <li class="mb-2">Nama spot akan muncul sebagai judul pada viewer virtual tour.</li>
                                <li class="mb-2">Deskripsi akan muncul saat pengunjung masuk ke spot ini.</li>
                            </ul>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-2"></i>Simpan Spot Baru
                                </button>
                                <a href="{{ route('admin.virtual-tours.spots.index', $virtualTour->id) }}" class="btn btn-light border">Batal</a>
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
    let createViewer = null;

    function previewPanorama(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewSection').style.display = 'block';
                document.getElementById('panorama-create-viewer').style.display = 'block';
                
                if (createViewer) {
                    createViewer.destroy();
                }

                setTimeout(() => {
                    createViewer = pannellum.viewer('panorama-create-viewer', {
                        "type": "equirectangular",
                        "panorama": e.target.result,
                        "autoLoad": true,
                        "autoRotate": -1
                    });
                }, 100);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
