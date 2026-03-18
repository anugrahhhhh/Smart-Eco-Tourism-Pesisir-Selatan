@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card stat-card-primary">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-2">Total Destinations</h6>
                    <h2 class="mb-0">{{ $stats['destinations'] }}</h2>
                </div>
                <i class="bi bi-pin-map" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card stat-card-success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-2">Virtual Tours</h6>
                    <h2 class="mb-0">{{ $stats['virtual_tours'] }}</h2>
                </div>
                <i class="bi bi-camera-video" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card stat-card-warning">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-2">Educational Content</h6>
                    <h2 class="mb-0">{{ $stats['educational_contents'] }}</h2>
                </div>
                <i class="bi bi-book" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card stat-card-info">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-2">Total Users</h6>
                    <h2 class="mb-0">{{ $stats['users'] }}</h2>
                </div>
                <i class="bi bi-people" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Destinations</h5>
                <a href="{{ route('admin.destinations.index') }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Location</th>
                                <th>Views</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDestinations as $destination)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($destination->thumbnail)
                                                <img src="{{ asset('storage/' . $destination->thumbnail) }}" 
                                                     class="rounded me-2" 
                                                     style="width: 40px; height: 40px; object-fit: cover;"
                                                     alt="{{ $destination->name }}">
                                            @endif
                                            <strong>{{ $destination->name }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ $destination->location }}</td>
                                    <td>
                                        <i class="bi bi-eye text-muted me-1"></i>
                                        {{ $destination->view_count }}
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $destination->status == 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($destination->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.destinations.edit', $destination->id) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No destinations yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Popular Tours</h5>
                <a href="{{ route('admin.virtual-tours.index') }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($popularTours as $tour)
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $tour->name }}</h6>
                                    <small class="text-muted">
                                        <i class="bi bi-people me-1"></i>
                                        {{ $tour->completion_count }} completions
                                    </small>
                                </div>
                                <a href="{{ route('admin.virtual-tours.edit', $tour->id) }}" 
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted mb-0">No tours yet</p>
                    @endforelse
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add New Destination
                    </a>
                    <a href="{{ route('admin.virtual-tours.create') }}" class="btn btn-success">
                        <i class="bi bi-camera-video me-2"></i>
                        Create Virtual Tour
                    </a>
                    <a href="{{ route('admin.educational-contents.create') }}" class="btn btn-warning">
                        <i class="bi bi-book me-2"></i>
                        Add Educational Content
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection