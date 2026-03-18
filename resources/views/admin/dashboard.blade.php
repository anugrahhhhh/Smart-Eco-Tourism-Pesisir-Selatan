@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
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

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-shield-fill text-danger" style="font-size: 2.5rem;"></i>
                <h3 class="mt-3 mb-1">{{ $stats['admins'] }}</h3>
                <p class="text-muted mb-0">Admins</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-person-fill text-info" style="font-size: 2.5rem;"></i>
                <h3 class="mt-3 mb-1">{{ $stats['tourists'] }}</h3>
                <p class="text-muted mb-0">Tourists</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-people-fill text-warning" style="font-size: 2.5rem;"></i>
                <h3 class="mt-3 mb-1">{{ $stats['stakeholders'] }}</h3>
                <p class="text-muted mb-0">Stakeholders</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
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
                                            <strong>{{ Str::limit($destination->name, 20) }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ Str::limit($destination->location, 20) }}</td>
                                    <td>
                                        <i class="bi bi-eye text-muted me-1"></i>
                                        {{ $destination->view_count }}
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $destination->status == 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($destination->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No destinations yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Users</h5>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($recentUsers as $user)
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex align-items-center flex-grow-1">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 40px; height: 40px; font-weight: bold; flex-shrink: 0;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ $user->name }}</h6>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </div>
                                </div>
                                <div class="text-end" style="min-width: 100px;">
                                    @php $primaryRole = $user->getRole(); @endphp
                                    @if($primaryRole == 'admin')
                                        <span class="badge bg-danger">Admin</span>
                                    @elseif($primaryRole == 'tourist')
                                        <span class="badge bg-info">Tourist</span>
                                    @else
                                        <span class="badge bg-warning">Stakeholder</span>
                                    @endif
                                    <br>
                                    <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted mb-0 py-3">No users yet</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle me-2"></i>
                            Add Destination
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.virtual-tours.create') }}" class="btn btn-success w-100">
                            <i class="bi bi-camera-video me-2"></i>
                            Create Virtual Tour
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.educational-contents.create') }}" class="btn btn-warning w-100">
                            <i class="bi bi-book me-2"></i>
                            Add Educational Content
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-info w-100">
                            <i class="bi bi-person-plus me-2"></i>
                            Add User
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection