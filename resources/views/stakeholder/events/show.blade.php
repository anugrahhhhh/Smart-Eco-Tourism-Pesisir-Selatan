@extends('layouts.stakeholder')

@section('title', 'Event Details')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1>{{ $event->title }}</h1>
            <p>{{ $event->destination->name ?? 'No destination' }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('stakeholder.events.edit', $event) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-2"></i>Edit
            </a>
            <form method="POST" action="{{ route('stakeholder.events.destroy', $event) }}" style="display:inline;">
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
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Description</h5>
                <p class="card-text">{{ $event->description }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Event Details</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Start Date:</strong><br>{{ $event->start_date->format('d M Y H:i') }}</p>
                        <p><strong>End Date:</strong><br>{{ $event->end_date->format('d M Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Location:</strong><br>{{ $event->location ?? '-' }}</p>
                        <p><strong>Status:</strong><br>
                            @if($event->status == 'planning')
                                <span class="badge badge-info">Planning</span>
                            @elseif($event->status == 'ongoing')
                                <span class="badge badge-success">Ongoing</span>
                            @elseif($event->status == 'completed')
                                <span class="badge badge-success">Completed</span>
                            @else
                                <span class="badge badge-danger">Cancelled</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Participants</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Expected Participants:</strong><br>{{ $event->expected_participants ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Actual Participants:</strong><br>{{ $event->actual_participants ?? '-' }}</p>
                    </div>
                </div>
                @if($event->outcomes)
                    <hr>
                    <p><strong>Outcomes:</strong><br>{{ $event->outcomes }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title mb-3">Quick Info</h6>
                <p><strong>Created:</strong><br><small>{{ $event->created_at->format('d M Y H:i') }}</small></p>
                <p><strong>Updated:</strong><br><small>{{ $event->updated_at->format('d M Y H:i') }}</small></p>
                <a href="{{ route('stakeholder.events.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-arrow-left me-2"></i>Back to Events
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
