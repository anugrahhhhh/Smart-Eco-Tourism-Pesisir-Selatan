@extends('layouts.stakeholder')

@section('title', 'Content Validation')

@section('content')
<!-- Page Header -->
<div class="page-header mb-4">
    <h1><i class="bi bi-check-circle me-2"></i>Validasi Konten Edukasi</h1>
    <p>Verifikasi dan validasi konten yang diunggah</p>
</div>

<!-- Statistics -->
<section class="py-4">
    <div class="container">
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="mb-0 text-warning">{{ $stats['pending'] }}</h3>
                        <small class="text-muted">Menunggu Validasi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="mb-0 text-success">{{ $stats['approved'] }}</h3>
                        <small class="text-muted">Disetujui</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="mb-0 text-danger">{{ $stats['rejected'] }}</h3>
                        <small class="text-muted">Ditolak</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <a href="{{ route('stakeholder.validation.history') }}" class="btn btn-outline-primary w-100 h-100 d-flex align-items-center justify-content-center">
                    <i class="bi bi-history me-2"></i>Riwayat
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Pending Content -->
<section class="py-4">
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Konten Menunggu Validasi</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Tipe</th>
                                <th>Pembuat</th>
                                <th>Tanggal Submit</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contents as $content)
                                <tr>
                                    <td>
                                        <strong>{{ $content->title }}</strong><br>
                                        <small class="text-muted">{{ $content->destination?->name ?? 'No Destination' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $content->type == 'video' ? 'danger' : 'info' }}">
                                            {{ ucfirst($content->type) }}
                                        </span>
                                    </td>
                                    <td>{{ $content->submittedBy?->name ?? 'System' }}</td>
                                    <td>{{ $content->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('stakeholder.validation.show', $content) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>Lihat
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Tidak ada konten yang menunggu validasi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($contents->hasPages())
                    <div class="p-3 d-flex justify-content-center">
                        {{ $contents->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
