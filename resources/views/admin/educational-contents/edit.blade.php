@extends('layouts.admin')

@section('title', 'Edit Educational Content')
@section('page-title', 'Edit Educational Content')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.educational-contents.update', $educationalContent->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               value="{{ old('title', $educationalContent->title) }}" 
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="type" class="form-label">Content Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('type') is-invalid @enderror" 
                                id="type" 
                                name="type" 
                                required>
                            <option value="article" 
                                {{ old('type', $educationalContent->type) == 'article' ? 'selected' : '' }}>
                                Article
                            </option>
                            <option value="video" 
                                {{ old('type', $educationalContent->type) == 'video' ? 'selected' : '' }}>
                                Video
                            </option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                  id="content" 
                                  name="content" 
                                  rows="12" 
                                  required>{{ old('content', $educationalContent->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="video_url" class="form-label">Video URL (YouTube, Instagram, etc.)</label>
                        <input type="url" 
                               class="form-control @error('video_url') is-invalid @enderror" 
                               id="video_url" 
                               name="video_url" 
                               value="{{ old('video_url', $educationalContent->video_url) }}"
                               placeholder="https://www.youtube.com/watch?v=...">
                        @error('video_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Optional - Paste the full video URL</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="journal_url" class="form-label">Journal/Source URL</label>
                        <input type="url" 
                               class="form-control @error('journal_url') is-invalid @enderror" 
                               id="journal_url" 
                               name="journal_url" 
                               value="{{ old('journal_url', $educationalContent->journal_url) }}"
                               placeholder="https://example.com/article">
                        @error('journal_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Optional - Link to the original journal or source article</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="thumbnail" class="form-label">Thumbnail Image</label>
                        @if($educationalContent->thumbnail)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $educationalContent->thumbnail) }}" 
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
                            <option value="published" 
                                {{ old('status', $educationalContent->status) == 'published' ? 'selected' : '' }}>
                                Published
                            </option>
                            <option value="draft" 
                                {{ old('status', $educationalContent->status) == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>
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
                                Content Statistics
                            </h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td>Created:</td>
                                    <td class="text-end">{{ $educationalContent->created_at->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td>Views:</td>
                                    <td class="text-end">{{ $educationalContent->view_count }}</td>
                                </tr>
                                <tr>
                                    <td>Slug:</td>
                                    <td class="text-end"><small>{{ Str::limit($educationalContent->slug, 20) }}</small></td>
                                </tr>
                            </table>
                            
                            <hr>
                            
                            <a href="{{ route('educational.show', $educationalContent->slug) }}" 
                               class="btn btn-outline-primary btn-sm w-100" 
                               target="_blank">
                                <i class="bi bi-eye me-2"></i>
                                View Content
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>
                    Update Content
                </button>
                <a href="{{ route('admin.educational-contents.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection