@extends('layouts.stakeholder')

@section('title', 'Activity Details')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1>{{ $activity->title }}</h1>
            <p>{{ $activity->destination->name ?? 'No destination' }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('stakeholder.conservation.edit', $activity) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-2"></i>Edit
            </a>
            <form method="POST" action="{{ route('stakeholder.conservation.destroy', $activity) }}" style="display:inline;">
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
        @if($activity->image)
            <div class="card mb-4">
                <img src="{{ asset('storage/' . $activity->image) }}" alt="Activity image" class="card-img-top" style="object-fit: cover; height: 300px;">
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Description</h5>
                <p class="card-text">{{ $activity->description }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Activity Details</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Category:</strong><br><span class="badge badge-info">{{ ucfirst($activity->category) }}</span></p>
                        <p><strong>Start Date:</strong><br>{{ $activity->start_date->format('d M Y H:i') }}</p>
                        <p><strong>Volunteers:</strong><br>{{ $activity->volunteers_count ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong><br>
                            @if($activity->status == 'planned')
                                <span class="badge badge-info">Planned</span>
                            @elseif($activity->status == 'in_progress')
                                <span class="badge badge-warning">In Progress</span>
                            @else
                                <span class="badge badge-success">Completed</span>
                            @endif
                        </p>
                        @if($activity->end_date)
                            <p><strong>End Date:</strong><br>{{ $activity->end_date->format('d M Y H:i') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if($activity->results)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Results</h5>
                    <p class="card-text">{{ $activity->results }}</p>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title mb-3">Quick Info</h6>
                <p><strong>Created:</strong><br><small>{{ $activity->created_at->format('d M Y H:i') }}</small></p>
                <p><strong>Updated:</strong><br><small>{{ $activity->updated_at->format('d M Y H:i') }}</small></p>
                <a href="{{ route('stakeholder.conservation.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-arrow-left me-2"></i>Back to Activities
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
