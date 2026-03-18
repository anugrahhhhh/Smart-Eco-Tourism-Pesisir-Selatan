@extends('layouts.stakeholder')

@section('title', 'Environmental Reports')

@section('content')
<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="bi bi-exclamation-triangle me-2"></i>Laporan Lingkungan</h1>
        <p>Laporkan masalah lingkungan dan pantau penyelesaiannya</p>
    </div>
    <a href="{{ route('stakeholder.environmental.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-circle me-2"></i>Laporan Baru
    </a>
</div>

<!-- Reports List -->
<section class="py-4">
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Tipe Laporan</th>
                                <th>Destinasi</th>
                                <th>Deskripsi</th>
                                <th>Tingkat Keparahan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $report)
                                <tr>
                                    <td><strong>{{ ucfirst($report->report_type) }}</strong></td>
                                    <td>{{ $report->destination?->name ?? 'No Destination' }}</td>
                                    <td><small>{{ Str::limit($report->description, 50) }}</small></td>
                                    <td>
                                        <span class="badge bg-{{ $report->severity == 'critical' ? 'danger' : ($report->severity == 'high' ? 'warning' : ($report->severity == 'medium' ? 'info' : 'secondary')) }}">
                                            {{ ucfirst($report->severity) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $report->status == 'reported' ? 'warning' : ($report->status == 'investigating' ? 'info' : 'success') }}">
                                            {{ ucfirst($report->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $report->reported_at->format('d M Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('stakeholder.environmental.show', $report) }}" class="btn btn-outline-primary" title="Lihat">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('stakeholder.environmental.edit', $report) }}" class="btn btn-outline-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('stakeholder.environmental.destroy', $report) }}" class="d-inline"
                                                  onsubmit="return confirm('Yakin?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada laporan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($reports->hasPages())
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $reports->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
