@extends('layouts.stakeholder')

@section('title', 'Stakeholder Dashboard')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <h1><i class="bi bi-graph-up me-2"></i>Stakeholder Dashboard</h1>
    <p>Monitor wisata, konservasi, dan laporan lingkungan</p>
</div>

<!-- Statistics Cards -->
<section class="py-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card border-left-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-0">Event Wisata</h6>
                                <h3 class="mb-0 mt-2">{{ $stats['tourism_events'] }}</h3>
                            </div>
                            <i class="bi bi-calendar-event text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-left-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-0">Aktivitas Konservasi</h6>
                                <h3 class="mb-0 mt-2">{{ $stats['conservation_activities'] }}</h3>
                            </div>
                            <i class="bi bi-leaf text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-left-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-0">Laporan Lingkungan</h6>
                                <h3 class="mb-0 mt-2">{{ $stats['environmental_reports'] }}</h3>
                            </div>
                            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-left-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-0">Konten Menunggu</h6>
                                <h3 class="mb-0 mt-2">{{ $stats['content_pending_validation'] }}</h3>
                            </div>
                            <i class="bi bi-clock-history text-info" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Additional Stats -->
<section class="py-4" style="background-color: var(--bg-light);">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-people text-primary" style="font-size: 2rem;"></i>
                        <h5 class="mt-3 mb-1">Total Pengunjung</h5>
                        <h3 class="mb-0">{{ $stats['total_participants'] }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-person-check text-success" style="font-size: 2rem;"></i>
                        <h5 class="mt-3 mb-1">Total Relawan</h5>
                        <h3 class="mb-0">{{ $stats['volunteers_count'] }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Menu Cepat</h5>
                        <div class="d-grid gap-2">
                            <a href="{{ route('stakeholder.events.create') }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-plus-circle me-1"></i>Event Baru
                            </a>
                            <a href="{{ route('stakeholder.conservation.create') }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-plus-circle me-1"></i>Aktivitas Konservasi
                            </a>
                            <a href="{{ route('stakeholder.environmental.create') }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-plus-circle me-1"></i>Laporan Lingkungan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Section -->
        <div class="row g-3 mt-2">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3"><i class="bi bi-download me-2"></i>Export Data</h5>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <a href="{{ route('stakeholder.export.events') }}" class="btn btn-outline-primary w-100" title="Export semua event wisata ke CSV">
                                    <i class="bi bi-file-earmark-csv me-1"></i>Events (CSV)
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('stakeholder.export.activities') }}" class="btn btn-outline-success w-100" title="Export semua aktivitas konservasi ke CSV">
                                    <i class="bi bi-file-earmark-csv me-1"></i>Activities (CSV)
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('stakeholder.export.reports') }}" class="btn btn-outline-warning w-100" title="Export semua laporan lingkungan ke CSV">
                                    <i class="bi bi-file-earmark-csv me-1"></i>Reports (CSV)
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Events & Activities -->
<section class="py-4">
    <div class="container">
        <div class="row g-3">
            <!-- Recent Events -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Event Wisata Terbaru</h5>
                        <a href="{{ route('stakeholder.events.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <tbody>
                                    @forelse($recentEvents as $event)
                                        <tr>
                                            <td>
                                                <strong>{{ $event->title }}</strong><br>
                                                <small class="text-muted">{{ $event->destination?->name ?? 'No Destination' }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $event->status == 'planning' ? 'info' : ($event->status == 'ongoing' ? 'warning' : 'success') }}">
                                                    {{ ucfirst($event->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-3">Belum ada event</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Conservation Activities -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Aktivitas Konservasi Terbaru</h5>
                        <a href="{{ route('stakeholder.conservation.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <tbody>
                                    @forelse($recentActivities as $activity)
                                        <tr>
                                            <td>
                                                <strong>{{ $activity->title }}</strong><br>
                                                <small class="text-muted">{{ ucfirst($activity->category) }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $activity->status == 'planned' ? 'secondary' : ($activity->status == 'in_progress' ? 'warning' : 'success') }}">
                                                    {{ ucfirst(str_replace('_', ' ', $activity->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-3">Belum ada aktivitas</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Critical Reports & Tour Performance -->
<section class="py-4" style="background-color: var(--bg-light);">
    <div class="container">
        <div class="row g-3">
            <!-- Critical Reports -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Laporan Kritis</h5>
                        <a href="{{ route('stakeholder.environmental.index') }}" class="btn btn-sm btn-outline-danger">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <tbody>
                                    @forelse($criticalReports as $report)
                                        <tr>
                                            <td>
                                                <strong>{{ ucfirst($report->report_type) }}</strong><br>
                                                <small class="text-muted">{{ Str::limit($report->description, 50) }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $report->severity == 'critical' ? 'danger' : ($report->severity == 'high' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($report->severity) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-3">Tidak ada laporan kritis</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tour Performance -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Virtual Tour Terpopuler</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead style="background-color: var(--bg-light);">
                                    <tr>
                                        <th>Tour Name</th>
                                        <th>Penyelesaian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tourPerformance as $tour)
                                        <tr>
                                            <td>
                                                <strong>{{ $tour->name }}</strong><br>
                                                <small class="text-muted">{{ $tour->destination?->name ?? 'No Destination' }}</small>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-success" role="progressbar" 
                                                         data-completion="{{ min($tour->completion_count / 10 * 100, 100) }}"
                                                         aria-valuenow="{{ $tour->completion_count }}" 
                                                         aria-valuemin="0" aria-valuemax="100">
                                                        {{ $tour->completion_count }}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-3">Belum ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .border-left-primary {
        border-left: 4px solid var(--primary-color) !important;
    }
    .border-left-success {
        border-left: 4px solid var(--success) !important;
    }
    .border-left-warning {
        border-left: 4px solid var(--warning) !important;
    }
    .border-left-info {
        border-left: 4px solid var(--info) !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.progress-bar[data-completion]').forEach(bar => {
        const width = parseFloat(bar.getAttribute('data-completion'));
        bar.style.width = width + '%';
    });
});
</script>

@endsection
