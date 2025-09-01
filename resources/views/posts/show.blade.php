@extends('layouts.app')

@section('title', $post->subject . ' - Board System')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <!-- Header -->
            <div class="mb-4 text-center text-lg-start">
                <h1 class="h2 fw-bold text-dark">Board View</h1>
            </div>

            <!-- Post Details Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light text-dark fw-semibold">
                    Post Details
                </div>
                <div class="card-body p-3 p-md-4">
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0 align-middle">
                            <tbody>
                                <!-- Subject Row -->
                                <tr class="border-bottom">
                                    <th scope="row" class="bg-light text-dark fw-semibold" style="width: 130px;">Subject</th>
                                    <td>{{ $post->subject }}</td>
                                </tr>
                                
                                <!-- Writer Row -->
                                <tr class="border-bottom">
                                    <th scope="row" class="bg-light text-dark fw-semibold">Writer</th>
                                    <td>{{ $post->name }}</td>
                                </tr>
                                
                                <!-- Date Row -->
                                <tr class="border-bottom">
                                    <th scope="row" class="bg-light text-dark fw-semibold">Date</th>
                                    <td>
                                        {{ $post->created_at->format('Y-m-d H:i:s') }}
                                        @if($post->updated_at != $post->created_at)
                                            <small class="text-muted ms-2">(Updated: {{ $post->updated_at->format('Y-m-d H:i:s') }})</small>
                                        @endif
                                    </td>
                                </tr>
                                
                                <!-- Message Row -->
                                <tr class="border-bottom">
                                    <th scope="row" class="bg-light text-dark fw-semibold align-top">Message</th>
                                    <td>
                                        <div class="post-message" style="white-space: pre-wrap;">
                                            {!! e($post->message) !!}
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- File Row -->
                                <tr>
                                    <th scope="row" class="bg-light text-dark fw-semibold">File</th>
                                    <td>
                                        @if($post->hasFile())
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <span class="text-truncate" style="max-width: 70%;">
                                                    {{ $post->file_name }}
                                                </span>
                                                <a href="{{ route('posts.download', $post) }}" 
                                                   class="btn btn-sm btn-outline-dark d-inline-flex align-items-center px-3">
                                                    <i class="fas fa-download me-1"></i> Download
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-muted fst-italic">No file attached</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
          <div class="text-center mt-4">
    <div class="btn-group gap-3">
        <button type="button" class="btn btn-outline-dark px-4" 
                onclick="window.location.href='{{ route('posts.index') }}'">
            List
        </button>
        <button type="button" class="btn btn-dark px-4" 
                onclick="window.location.href='{{ route('posts.edit', $post) }}'">
            Modify
        </button>
    </div>
</div>

            <!-- Navigation (Previous/Next Posts) -->
            @php
                $prevPost = \App\Models\Post::where('id', '<', $post->id)->orderBy('id', 'desc')->first();
                $nextPost = \App\Models\Post::where('id', '>', $post->id)->orderBy('id', 'asc')->first();
            @endphp
            
            @if($prevPost || $nextPost)
                                    <div class="row mt-5 g-3">
                                        <div class="col-12 col-md-6">
                                            @if($prevPost)
                                            <div class="card h-100 border-start border-1 border-dark shadow-sm" 
                        style="cursor: pointer;" 
                        onclick="window.location='{{ route('posts.show', $prevPost) }}'">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="bg-dark text-white rounded-circle d-flex justify-content-center align-items-center" 
                            style="width: 40px; height: 40px;">
                        <i class="fas fa-chevron-left fs-5 m-0"></i>
                        </div>
                        <div>
                        <div class="small text-muted mb-1">Previous </div>
                        <div class="fw-semibold text-dark fs-1">
                        
                        </div>
                        </div>
                    </div>
                    </div>
                        @endif
                    </div>
                  @if($nextPost)
                        <div class="col-12 col-md-6">
                            <div class="card h-100 border-end border-1 border-dark shadow-sm"
                                 style="cursor: pointer;"
                                 onclick="window.location='{{ route('posts.show', $nextPost) }}'">
                        
                                <div class="card-body d-flex align-items-center justify-content-end gap-3 p-3">
                                    <div class="text-end">
                                        <div class="small text-muted mb-1">Next</div>
                                        <div class="fw-semibold text-dark fs-6">
                                         
                                        </div>
                                    </div>
                                    <div class="bg-dark text-white rounded-circle d-flex justify-content-center align-items-center" 
                                         style="width: 40px; height: 40px;">
                                        <i class="fas fa-chevron-right fs-5 m-0"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection



<style>
.table td {
    vertical-align: middle;
    border: none;
}

.table tr.border-bottom td {
    border-bottom: 1px solid #dee2e6;
}

.bg-light {
    background-color: #f8f9fa !important;
}

.post-message {
    line-height: 1.6;
    white-space: pre-wrap;
    word-wrap: break-word;
    min-height: 100px;
}

.btn {
    border-radius: 6px;
    font-weight: 500;
    text-transform: lowercase;
    font-size: 0.9rem;
}

.btn-outline-secondary {
    border-color: #6c757d;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
}

.btn-primary {
    background-color: #6c757d;
    border-color: #6c757d;
}

.card {
    border-radius: 12px;
}

.card.border {
    border: 1px solid #dee2e6 !important;
    transition: all 0.2s ease;
}

.card.border:hover {
    border-color: #6c757d !important;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
}

.text-decoration-none:hover {
    text-decoration: underline !important;
}

@media (max-width: 768px) {
    .table td:first-child {
        width: 100px;
        font-size: 0.9rem;
    }
    
    .post-message {
        font-size: 0.95rem;
    }
}
</style>
