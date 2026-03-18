@extends('layouts.admin')

@section('title', 'Virtual Tours')
@section('page-title', 'Manage Virtual Tours')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Virtual Tours</h5>
        <a href="{{ route('admin.virtual-tours.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Add New Tour
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Tour Name</th>
                        <th>Destination</th>
                        <th>Duration</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Pastikan variabel di sini $tours --}}
                    @forelse($tours as $tour)
                        <tr>
                            <td>{{ $loop->iteration + ($tours->currentPage() - 1) * $tours->perPage() }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($tour->thumbnail)
                                        <img src="{{ Storage::url($tour->thumbnail) }}" 
                                             class="rounded me-2" 
                                             style="width: 50px; height: 50px; object-fit: cover;"
                                             alt="{{ $tour->name }}">
                                    @else
                                        <div class="bg-secondary rounded me-2 d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px;">
                                            <i class="bi bi-camera-video text-white"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $tour->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $tour->slug }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $tour->destination->name ?? 'No Destination' }}</td>
                            <td>{{ $tour->duration }} min</td>
                            <td>
                                @php
                                    $badgeColor = [
                                        'easy' => 'success',
                                        'moderate' => 'warning',
                                        'hard' => 'danger'
                                    ][$tour->difficulty] ?? 'info';
                                @endphp
                                <span class="badge bg-{{ $badgeColor }}">
                                    {{ ucfirst($tour->difficulty) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $tour->status == 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($tour->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.virtual-tours.spots.index', $tour->id) }}" 
                                       class="btn btn-sm btn-outline-info"
                                       title="Manage Spots">
                                        <i class="bi bi-geo"></i>
                                    </a>

                                    <a href="{{ route('admin.virtual-tours.edit', $tour->id) }}" 
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.virtual-tours.destroy', $tour->id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure?');">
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
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-2 mb-0">No virtual tours found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($tours->hasPages())
            <div class="mt-3">
                {{ $tours->links() }}
            </div>
        @endif
    </div>
</div>
@endsection