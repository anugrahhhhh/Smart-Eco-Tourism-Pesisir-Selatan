@extends('layouts.admin')

@section('title', 'Destinations')
@section('page-title', 'Manage Destinations')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Destinations</h5>
        <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Add New Destination
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Destination</th>
                        <th>Location</th>
                        <th>Coordinates</th>
                        <th>Views</th>
                        <th>Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($destinations as $destination)
                        <tr>
                            <td>{{ $loop->iteration + ($destinations->currentPage() - 1) * $destinations->perPage() }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($destination->thumbnail)
                                        <img src="{{ asset('storage/' . $destination->thumbnail) }}" 
                                             class="rounded me-2" 
                                             style="width: 50px; height: 50px; object-fit: cover;"
                                             alt="{{ $destination->name }}">
                                    @else
                                        <div class="bg-secondary rounded me-2 d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px;">
                                            <i class="bi bi-image text-white"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $destination->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $destination->slug }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $destination->location }}</td>
                            <td>
                                <small>{{ $destination->latitude }}, {{ $destination->longitude }}</small>
                            </td>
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
                                <div class="btn-group" role="group">
                                    <a href="{{ route('destinations.show', $destination->slug) }}" 
                                       class="btn btn-sm btn-outline-info" 
                                       target="_blank"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.destinations.edit', $destination->id) }}" 
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.destinations.destroy', $destination->id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this destination?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-2 mb-0">No destinations found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($destinations->hasPages())
            <div class="mt-3">
                {{ $destinations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection