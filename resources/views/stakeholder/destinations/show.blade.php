@extends('layouts.stakeholder')

@section('title', 'Destination Details')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1>{{ $destination->name }}</h1>
            <p>
                @if($destination->status == 'active')
                    <span class="badge badge-success">Active</span>
                @else
                    <span class="badge badge-danger">Inactive</span>
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('stakeholder.destinations.edit', $destination) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-2"></i>Edit
            </a>
            <form method="POST" action="{{ route('stakeholder.destinations.destroy', $destination) }}" style="display:inline;">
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
        @if($destination->thumbnail)
            <div class="card mb-4">
                <img src="{{ asset('storage/' . $destination->thumbnail) }}" alt="Destination image" class="card-img-top" style="object-fit: cover; height: 300px;">
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Description</h5>
                <p class="card-text">{{ $destination->description }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Location</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Latitude:</strong><br>{{ $destination->latitude }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Longitude:</strong><br>{{ $destination->longitude }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Related Activities</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p>
                            <strong>Tourism Events:</strong><br>
                            {{ $destination->tourismEvents()->count() }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p>
                            <strong>Conservation Activities:</strong><br>
                            {{ $destination->conservationActivities()->count() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title mb-3">Quick Info</h6>
                <p><strong>Status:</strong><br>
                    @if($destination->status == 'active')
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Inactive</span>
                    @endif
                </p>
                <p><strong>Created:</strong><br><small>{{ $destination->created_at->format('d M Y H:i') }}</small></p>
                <p><strong>Updated:</strong><br><small>{{ $destination->updated_at->format('d M Y H:i') }}</small></p>
                <a href="{{ route('stakeholder.destinations.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-arrow-left me-2"></i>Back to Destinations
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
