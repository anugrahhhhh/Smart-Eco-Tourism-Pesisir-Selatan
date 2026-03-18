@extends('layouts.stakeholder')

@section('title', 'Edit Tourism Event')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-pencil-square me-2"></i>Edit Tourism Event</h1>
    <p>Update event details</p>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('stakeholder.events.update', $event) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="destination_id" class="form-label">Destination <span class="text-danger">*</span></label>
                        <select class="form-select @error('destination_id') is-invalid @enderror" id="destination_id" name="destination_id" required>
                            @foreach($destinations as $destination)
                                <option value="{{ $destination->id }}" {{ $event->destination_id == $destination->id ? 'selected' : '' }}>
                                    {{ $destination->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('destination_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Event Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ $event->title }}" required>
                        @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ $event->description }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') ? str_replace(' ', 'T', old('start_date')) : $event->start_date->format('Y-m-d\TH:i') }}" required>
                                @error('start_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                <small class="form-text text-muted">Format: YYYY-MM-DD HH:MM</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date') ? str_replace(' ', 'T', old('end_date')) : $event->end_date->format('Y-m-d\TH:i') }}" required>
                                @error('end_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                <small class="form-text text-muted">Format: YYYY-MM-DD HH:MM</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ $event->location }}">
                        @error('location')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="expected_participants" class="form-label">Expected Participants</label>
                                <input type="number" class="form-control" id="expected_participants" name="expected_participants" value="{{ $event->expected_participants }}" min="1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="actual_participants" class="form-label">Actual Participants</label>
                                <input type="number" class="form-control" id="actual_participants" name="actual_participants" value="{{ $event->actual_participants }}" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="outcomes" class="form-label">Outcomes</label>
                        <textarea class="form-control" id="outcomes" name="outcomes" rows="3">{{ $event->outcomes }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="planning" {{ $event->status == 'planning' ? 'selected' : '' }}>Planning</option>
                            <option value="ongoing" {{ $event->status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ $event->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $event->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Update Event
                        </button>
                        <a href="{{ route('stakeholder.events.show', $event) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            
            if (startDate) {
                document.getElementById('start_date').value = startDate.replace('T', ' ');
            }
            if (endDate) {
                document.getElementById('end_date').value = endDate.replace('T', ' ');
            }
        });
    });
</script>
@endsection
