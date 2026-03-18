@extends('layouts.admin')

@section('title', 'Educational Content')
@section('page-title', 'Manage Educational Content')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Educational Content</h5>
        <a href="{{ route('admin.educational-contents.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Add New Content
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Thumbnail</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Destination</th>
                        <th>Views</th>
                        <th>Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Menggunakan variabel $contents sesuai Controller --}}
                    @forelse($contents as $content)
                        <tr>
                            <td>{{ $loop->iteration + ($contents->currentPage() - 1) * $contents->perPage() }}</td>
                            <td>
                                @if($content->thumbnail)
                                    <img src="{{ Storage::url($content->thumbnail) }}" 
                                         class="rounded" 
                                         style="width: 50px; height: 50px; object-fit: cover;"
                                         alt="Thumbnail">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="bi bi-journal-text text-secondary"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ Str::limit($content->title, 40) }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($content->slug, 20) }}</small>
                            </td>
                            <td>
                                {{-- Menggunakan kolom 'type' (article/video) --}}
                                <span class="badge bg-{{ $content->type == 'video' ? 'danger' : 'info' }}">
                                    <i class="bi bi-{{ $content->type == 'video' ? 'play-circle' : 'file-text' }} me-1"></i>
                                    {{ ucfirst($content->type) }}
                                </span>
                            </td>
                            <td>
                                {{-- Menampilkan nama destinasi jika ada --}}
                                {{ $content->destination->name ?? 'General' }}
                            </td>
                            <td>
                                <i class="bi bi-eye text-muted me-1"></i>
                                {{ $content->view_count ?? 0 }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $content->status == 'published' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($content->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    @if(Route::has('educational.show'))
                                    <a href="{{ route('educational.show', $content->slug) }}" 
                                       class="btn btn-sm btn-outline-info" 
                                       target="_blank"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @endif

                                    <a href="{{ route('admin.educational-contents.edit', $content->id) }}" 
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.educational-contents.destroy', $content->id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this content?');">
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
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-journal-album" style="font-size: 3rem;"></i>
                                <p class="mt-2 mb-0">No educational content found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($contents->hasPages())
            <div class="mt-3">
                {{ $contents->links() }}
            </div>
        @endif
    </div>
</div>
@endsection