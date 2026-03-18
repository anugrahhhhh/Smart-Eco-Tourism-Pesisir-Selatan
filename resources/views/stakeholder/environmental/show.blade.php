@extends('layouts.stakeholder')

@section('title', 'Report Details')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1>Environmental Report</h1>
            <p>{{ $report->destination->name ?? 'No destination' }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('stakeholder.environmental.edit', $report) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-2"></i>Edit
            </a>
            <form method="POST" action="{{ route('stakeholder.environmental.destroy', $report) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                    <i class="bi bi-trash me-2"></i>Delete
                </button>
            </form>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        @if($report->image)
            <div class="card mb-4">
                <img src="{{ asset('storage/' . $report->image) }}" alt="Report image" class="card-img-top" style="object-fit: cover; height: 300px;">
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Description</h5>
                <p class="card-text">{{ $report->description }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Report Details</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Report Type:</strong><br><span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $report->report_type)) }}</span></p>
                        <p><strong>Severity:</strong><br>
                            @if($report->severity == 'low')
                                <span class="badge badge-success">Low</span>
                            @elseif($report->severity == 'medium')
                                <span class="badge badge-warning">Medium</span>
                            @elseif($report->severity == 'high')
                                <span class="badge badge-danger">High</span>
                            @else
                                <span class="badge bg-dark">Critical</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong><br>
                            @if($report->status == 'reported')
                                <span class="badge badge-info">Reported</span>
                            @elseif($report->status == 'investigating')
                                <span class="badge badge-warning">Investigating</span>
                            @else
                                <span class="badge badge-success">Resolved</span>
                            @endif
                        </p>
                        <p><strong>Reported:</strong><br>{{ $report->reported_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if($report->impact)
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Impact/Consequences</h5>
                    <p class="card-text">{{ $report->impact }}</p>
                </div>
            </div>
        @endif

        @if($report->resolution_notes)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Resolution Notes</h5>
                    <p class="card-text">{{ $report->resolution_notes }}</p>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title mb-3">Quick Info</h6>
                <p><strong>Created:</strong><br><small>{{ $report->created_at->format('d M Y H:i') }}</small></p>
                <p><strong>Updated:</strong><br><small>{{ $report->updated_at->format('d M Y H:i') }}</small></p>
                <a href="{{ route('stakeholder.environmental.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-arrow-left me-2"></i>Back to Reports
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
