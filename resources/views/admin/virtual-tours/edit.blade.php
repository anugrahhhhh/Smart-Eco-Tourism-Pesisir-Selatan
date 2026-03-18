@extends('layouts.admin')

@section('title', 'Edit Virtual Tour')
@section('page-title', 'Edit Virtual Tour')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.virtual-tours.update', $virtualTour->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="destination_id" class="form-label">Destination <span class="text-danger">*</span></label>
                        <select class="form-select @error('destination_id') is-invalid @enderror" 
                                id="destination_id" 
                                name="destination_id" 
                                required>
                            @foreach($destinations as $destination)
                                <option value="{{ $destination->id }}" 
                                    {{ old('destination_id', $virtualTour->destination_id) == $destination->id ? 'selected' : '' }}>
                                    {{ $destination->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('destination_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Tour Name <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $virtualTour->name) }}" 
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="4" 
                                  required>{{ old('description', $virtualTour->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="duration" class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('duration') is-invalid @enderror" 
                               id="duration" 
                               name="duration" 
                               value="{{ old('duration', $virtualTour->duration) }}" 
                               min="1"
                               required>
                        @error('duration')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="difficulty" class="form-label">Difficulty <span class="text-danger">*</span></label>
                        <select class="form-select @error('difficulty') is-invalid @enderror" 
                                id="difficulty" 
                                name="difficulty" 
                                required>
                            <option value="easy" {{ old('difficulty', $virtualTour->difficulty) == 'easy' ? 'selected' : '' }}>Easy</option>
                            <option value="moderate" {{ old('difficulty', $virtualTour->difficulty) == 'moderate' ? 'selected' : '' }}>Moderate</option>
                            <option value="hard" {{ old('difficulty', $virtualTour->difficulty) == 'hard' ? 'selected' : '' }}>Hard</option>
                        </select>
                        @error('difficulty')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="thumbnail" class="form-label">Thumbnail Image</label>
                        @if($virtualTour->thumbnail)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $virtualTour->thumbnail) }}" 
                                     class="img-thumbnail" 
                                     style="max-width: 200px;"
                                     alt="Current thumbnail">
                            </div>
                        @endif
                        <input type="file" 
                               class="form-control @error('thumbnail') is-invalid @enderror" 
                               id="thumbnail" 
                               name="thumbnail"
                               accept="image/*">
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Leave empty to keep current thumbnail</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" 
                                name="status" 
                                required>
                            <option value="active" {{ old('status', $virtualTour->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $virtualTour->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="mb-3">
                                <i class="bi bi-info-circle me-2"></i>
                                Tour Statistics
                            </h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td>Created:</td>
                                    <td class="text-end">{{ $virtualTour->created_at->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td>Completions:</td>
                                    <td class="text-end">{{ $virtualTour->completion_count }}</td>
                                </tr>
                                <tr>
                                    <td>Tour Spots:</td>
                                    <td class="text-end">{{ $virtualTour->tourSpots->count() }}</td>
                                </tr>
                            </table>
                            
                            <hr>
                            
                            <a href="{{ route('virtual-tours.show', $virtualTour->slug) }}" 
                               class="btn btn-outline-primary btn-sm w-100 mb-2" 
                               target="_blank">
                                <i class="bi bi-eye me-2"></i>
                                View Tour
                            </a>

                            <a href="{{ route('admin.virtual-tours.spots.index', $virtualTour->id) }}" 
                               class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-geo me-2"></i>
                                Manage Tour Spots
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>
                    Update Virtual Tour
                </button>
                <a href="{{ route('admin.virtual-tours.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection