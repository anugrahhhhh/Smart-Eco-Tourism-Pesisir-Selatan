@extends('layouts.stakeholder')

@section('title', 'Create Environmental Report')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-exclamation-triangle me-2"></i>Create Environmental Report</h1>
    <p>Report an environmental issue</p>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('stakeholder.environmental.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="destination_id" class="form-label">Destination <span class="text-danger">*</span></label>
                        <select class="form-select @error('destination_id') is-invalid @enderror" id="destination_id" name="destination_id" required>
                            <option value="">Select a destination</option>
                            @foreach($destinations as $destination)
                                <option value="{{ $destination->id }}" {{ old('destination_id') == $destination->id ? 'selected' : '' }}>
                                    {{ $destination->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('destination_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="report_type" class="form-label">Report Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('report_type') is-invalid @enderror" id="report_type" name="report_type" required>
                                    <option value="">Select type</option>
                                    @foreach($reportTypes as $type)
                                        <option value="{{ $type }}" {{ old('report_type') == $type ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('report_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="severity" class="form-label">Severity <span class="text-danger">*</span></label>
                                <select class="form-select @error('severity') is-invalid @enderror" id="severity" name="severity" required>
                                    <option value="">Select severity</option>
                                    @foreach($severities as $severity)
                                        <option value="{{ $severity }}" {{ old('severity') == $severity ? 'selected' : '' }}>
                                            {{ ucfirst($severity) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('severity')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="impact" class="form-label">Impact/Consequences</label>
                        <textarea class="form-control @error('impact') is-invalid @enderror" id="impact" name="impact" rows="3">{{ old('impact') }}</textarea>
                        @error('impact')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                        @error('image')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        <small class="form-text text-muted">Max size: 2MB (Image evidence of the issue)</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Submit Report
                        </button>
                        <a href="{{ route('stakeholder.environmental.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
