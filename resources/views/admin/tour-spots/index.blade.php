@extends('layouts.admin')

@section('title', 'Tour Spots - ' . $virtualTour->name)
@section('page-title', 'Manage Spots for: ' . $virtualTour->name)

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
<style>
    .panorama-preview-container {
        width: 100%;
        height: 450px;
        background-color: #000;
        border-radius: 8px;
        overflow: hidden;
    }
    .thumb-container {
        position: relative;
        width: 120px;
        height: 60px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }
    .thumb-container:hover {
        border-color: var(--primary);
        transform: scale(1.05);
    }
    .thumb-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .thumb-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        opacity: 0;
        transition: opacity 0.3s;
    }
    .thumb-container:hover .thumb-overlay {
        opacity: 1;
    }
</style>
@endpush

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Daftar Spot Tour</h5>
            <small class="text-muted">Kelola urutan dan gambar panorama 360°</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.virtual-tours.edit', $virtualTour->id) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <a href="{{ route('admin.virtual-tours.spots.create', $virtualTour->id) }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle me-2"></i>Tambah Spot Baru
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th width="80" class="ps-4">No</th>
                        <th>Nama Spot</th>
                        <th>Deskripsi Singkat</th>
                        <th>Preview 360°</th>
                        <th width="180" class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($spots as $spot)
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-light text-dark border">{{ $spot->order }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $spot->name }}</div>
                                <small class="text-muted">ID: #{{ $spot->id }}</small>
                            </td>
                            <td>
                                <span class="text-muted small">{{ Str::limit($spot->description, 80) }}</span>
                            </td>
                            <td>
                                <div class="thumb-container rounded shadow-sm overflow-hidden" 
                                     onclick="openPreview('{{ asset('storage/' . $spot->panorama_image) }}', '{{ $spot->name }}')">
                                    <img src="{{ asset('storage/' . $spot->panorama_image) }}" 
                                         alt="{{ $spot->name }}">
                                    <div class="thumb-overlay">
                                        <i class="bi bi-arrows-fullscreen fs-5"></i>
                                    </div>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm">
                                    <button type="button" 
                                            class="btn btn-sm btn-info text-white" 
                                            onclick="openPreview('{{ asset('storage/' . $spot->panorama_image) }}', '{{ $spot->name }}')"
                                            title="Preview Full 360°">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="{{ route('admin.virtual-tours.spots.edit', [$virtualTour->id, $spot->id]) }}" 
                                       class="btn btn-sm btn-primary"
                                       title="Edit Detail">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.virtual-tours.spots.destroy', [$virtualTour->id, $spot->id]) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus spot ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-geo-alt fs-1 d-block mb-3"></i>
                                    <p class="mb-0">Belum ada spot untuk tour ini.</p>
                                    <a href="{{ route('admin.virtual-tours.spots.create', $virtualTour->id) }}" class="btn btn-sm btn-primary mt-3">Tambah Sekarang</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 360 Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 overflow-hidden shadow-lg">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="previewTitle">360° Panorama Preview</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-black">
                <div id="panorama-preview-viewer" class="panorama-preview-container"></div>
            </div>
            <div class="modal-footer bg-light py-2 border-0">
                <div class="me-auto small text-muted">
                    <i class="bi bi-mouse-fill me-2"></i>Klik dan geser untuk melihat sekeliling. Gunakan scroll untuk zoom.
                </div>
                <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Tutup Preview</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
<script>
    let previewViewer = null;
    const previewModalEl = document.getElementById('previewModal');
    const bsPreviewModal = new bootstrap.Modal(previewModalEl);

    function openPreview(imageSrc, name) {
        document.getElementById('previewTitle').textContent = 'Preview 360°: ' + name;
        bsPreviewModal.show();
        
        // Initialize or Update Pannellum
        if (previewViewer) {
            previewViewer.destroy();
        }

        setTimeout(() => {
            previewViewer = pannellum.viewer('panorama-preview-viewer', {
                "type": "equirectangular",
                "panorama": imageSrc,
                "autoLoad": true,
                "autoRotate": -2,
                "compass": true,
                "hfov": 110
            });
        }, 400); // Wait for modal animation
    }
    
    // Clean up when modal closes
    previewModalEl.addEventListener('hidden.bs.modal', function () {
        if (previewViewer) {
            previewViewer.destroy();
            previewViewer = null;
        }
    });
</script>
@endpush

