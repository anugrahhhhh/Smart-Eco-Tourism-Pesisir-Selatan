@extends('layouts.stakeholder')

@section('title', 'Validation History')

@section('content')
<!-- Page Header -->
<div class="page-header mb-4">
    <h1><i class="bi bi-clock-history me-2"></i>Riwayat Validasi</h1>
    <p>Lihat konten yang sudah divalidasi (disetujui atau ditolak)</p>
</div>

<!-- Validation History -->
<section class="py-4">
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Riwayat Validasi Konten</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Judul Konten</th>
                                <th>Tipe</th>
                                <th>Pembuat</th>
                                <th>Validator</th>
                                <th>Status</th>
                                <th>Tanggal Validasi</th>
                                <th>Catatan</th>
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
                                    <td>{{ $content->validatedBy?->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $content->validation_status == 'approved' ? 'success' : 'danger' }}">
                                            <i class="bi bi-{{ $content->validation_status == 'approved' ? 'check-circle' : 'x-circle' }} me-1"></i>
                                            {{ ucfirst($content->validation_status) }}
                                        </span>
                                    </td>
                                    <td>{{ $content->validated_at ? $content->validated_at->format('d M Y H:i') : '-' }}</td>
                                    <td>
                                        <small class="text-muted">{{ $content->validation_notes ? Str::limit($content->validation_notes, 50) : '-' }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Tidak ada riwayat validasi</td>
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
