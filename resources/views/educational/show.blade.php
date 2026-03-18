@extends('layouts.app')

@section('title', $content->title)

@section('content')
<!-- Header -->
<section class="py-5" style="background-color: var(--bg-light);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <span class="badge bg-{{ $content->type == 'video' ? 'danger' : 'info' }} mb-3">
                    <i class="bi bi-{{ $content->type == 'video' ? 'play-circle' : 'file-text' }} me-1"></i>
                    {{ ucfirst($content->type) }}
                </span>
                <h1 class="display-5 fw-bold mb-3">{{ $content->title }}</h1>
                <div class="text-muted">
                    <i class="bi bi-calendar3 me-2"></i>
                    {{ $content->created_at->format('d F Y') }}
                    <span class="mx-2">•</span>
                    <i class="bi bi-eye me-2"></i>
                    {{ $content->view_count }} views
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Featured Image -->
                @if($content->thumbnail)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $content->thumbnail) }}" 
                             class="img-fluid rounded" 
                             alt="{{ $content->title }}">
                    </div>
                @endif
                
                <!-- Video Section -->
                @if($content->video_url)
                    <div class="mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">
                                    <i class="bi bi-play-circle me-2"></i>Video
                                </h5>
                                <div class="ratio ratio-16x9">
                                    @php
                                        $videoUrl = $content->video_url;
                                        $embedUrl = '';
                                        
                                        if (strpos($videoUrl, 'youtube.com') !== false || strpos($videoUrl, 'youtu.be') !== false) {
                                            preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $videoUrl, $matches);
                                            if (!empty($matches[1])) {
                                                $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                                            }
                                        } elseif (strpos($videoUrl, 'instagram.com') !== false) {
                                            $embedUrl = $videoUrl . 'embed/';
                                        } elseif (strpos($videoUrl, 'vimeo.com') !== false) {
                                            preg_match('/vimeo\.com\/(\d+)/', $videoUrl, $matches);
                                            if (!empty($matches[1])) {
                                                $embedUrl = 'https://player.vimeo.com/video/' . $matches[1];
                                            }
                                        } else {
                                            $embedUrl = $videoUrl;
                                        }
                                    @endphp
                                    
                                    @if($embedUrl)
                                        <iframe src="{{ $embedUrl }}" 
                                                title="Video Player"
                                                allowfullscreen 
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                style="border: none; border-radius: 8px;">
                                        </iframe>
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                             style="height: 400px;">
                                            <a href="{{ $videoUrl }}" target="_blank" class="btn btn-primary">
                                                <i class="bi bi-link-45deg me-2"></i>
                                                Buka Video
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                
                <!-- Content Body -->
                <div class="card">
                    <div class="card-body p-4">
                        <div class="content-body">
                            {!! nl2br(e($content->content)) !!}
                        </div>
                    </div>
                </div>
                
                <!-- Additional Resources Section -->
                @if($content->video_url || $content->journal_url)
                    <div class="card mt-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="bi bi-link-45deg me-2"></i>Sumber dan Referensi
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($content->video_url)
                                <div class="mb-3 pb-3 border-bottom">
                                    <h6 class="mb-2">
                                        <i class="bi bi-play-circle text-danger me-2"></i>Video URL
                                    </h6>
                                    <a href="{{ $content->video_url }}" 
                                       target="_blank" 
                                       rel="noopener noreferrer"
                                       class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>
                                        Buka Video
                                    </a>
                                    <small class="text-muted d-block mt-1">{{ $content->video_url }}</small>
                                </div>
                            @endif
                            
                            @if($content->journal_url)
                                <div>
                                    <h6 class="mb-2">
                                        <i class="bi bi-book text-info me-2"></i>Journal/Source URL
                                    </h6>
                                    <a href="{{ $content->journal_url }}" 
                                       target="_blank" 
                                       rel="noopener noreferrer"
                                       class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>
                                        Baca Sumber Asli
                                    </a>
                                    <small class="text-muted d-block mt-1">{{ $content->journal_url }}</small>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
                
                <!-- Share Section -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="mb-3">
                            @if($content->type == 'video')
                                Bagikan Video Ini
                            @else
                                Bagikan Artikel Ini
                            @endif
                        </h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary" onclick="shareContent('facebook')">
                                <i class="bi bi-facebook me-1"></i>
                                Facebook
                            </button>
                            <button class="btn btn-outline-info" onclick="shareContent('twitter')">
                                <i class="bi bi-twitter me-1"></i>
                                Twitter
                            </button>
                            <button class="btn btn-outline-success" onclick="shareContent('whatsapp')">
                                <i class="bi bi-whatsapp me-1"></i>
                                WhatsApp
                            </button>
                            <button class="btn btn-outline-secondary" onclick="copyLink()">
                                <i class="bi bi-link-45deg me-1"></i>
                                Copy Link
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Related Content -->
                @if($relatedContents->count() > 0)
                    <div class="mt-5">
                        <h3 class="mb-4">
                            @if($content->type == 'video')
                                Video Terkait
                            @else
                                Artikel Terkait
                            @endif
                        </h3>
                        <div class="row g-3">
                            @foreach($relatedContents as $related)
                                <div class="col-md-4">
                                    <div class="card h-100">
                                        @if($related->thumbnail)
                                            <img src="{{ asset('storage/' . $related->thumbnail) }}" 
                                                 class="card-img-top" 
                                                 style="height: 150px; object-fit: cover;"
                                                 alt="{{ $related->title }}">
                                        @endif
                                        <div class="card-body">
                                            <h6 class="card-title">{{ Str::limit($related->title, 50) }}</h6>
                                            <p class="card-text small">
                                                {{ Str::limit(strip_tags($related->content), 80) }}
                                            </p>
                                            <a href="{{ route('educational.show', $related->slug) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                Baca
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function shareContent(platform) {
    const url = window.location.href;
    const text = '{{ $content->title }}';
    
    let shareUrl = '';
    
    switch(platform) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`;
            break;
        case 'whatsapp':
            shareUrl = `https://wa.me/?text=${encodeURIComponent(text + ' ' + url)}`;
            break;
    }
    
    if(shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400');
    }
}

function copyLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        alert('Link berhasil disalin!');
    });
}
</script>
@endpush
