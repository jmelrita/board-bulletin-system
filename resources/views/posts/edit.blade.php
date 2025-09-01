@extends('layouts.app')

@section('title', 'Board Modify - Bulletin System')

@section('content')
<style>
    /* Override Bootstrap primary colors with black/gray tones */
    .btn-primary {
        background-color: #000 !important;
        border-color: #000 !important;
        color: #fff !important;
    }
    .btn-primary:hover, .btn-primary:focus {
        background-color: #333 !important;
        border-color: #333 !important;
        color: #fff !important;
    }
    .btn-outline-secondary {
        color: #000 !important;
        border-color: #6c757d !important; /* gray */
    }
    .btn-outline-secondary:hover, .btn-outline-secondary:focus {
        background-color: #6c757d !important;
        color: #fff !important;
        border-color: #6c757d !important;
    }
    .alert-info {
        background-color: #f8f9fa !important; /* very light gray */
        color: #212529 !important; /* dark text */
        border: 1px solid #ced4da !important;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <!-- Header -->
            <div class="mb-4 text-center text-lg-start">
                <h1 class="h2 mb-0 text-dark fw-bold">Board Modify</h1>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Writer Field -->
                        <div class="row mb-4 align-items-center">
                            <label for="name" class="col-sm-2 col-form-label fw-medium text-dark">Writer</label>
                            <div class="col-sm-10">
                                <input type="text" id="name" name="name" 
                                    class="form-control @error('name') is-invalid @enderror" 
                                    value="{{ old('name', $post->name) }}" 
                                    placeholder="Enter your name" required aria-describedby="nameHelp">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Subject Field -->
                        <div class="row mb-4 align-items-center">
                            <label for="subject" class="col-sm-2 col-form-label fw-medium text-dark">Subject</label>
                            <div class="col-sm-10">
                                <input type="text" id="subject" name="subject" 
                                    class="form-control @error('subject') is-invalid @enderror" 
                                    value="{{ old('subject', $post->subject) }}" 
                                    placeholder="Enter post subject" required aria-describedby="subjectHelp">
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Message Field -->
                        <div class="row mb-4">
                            <label for="message" class="col-sm-2 col-form-label fw-medium text-dark">Message</label>
                            <div class="col-sm-10">
                                <textarea id="message" name="message" rows="12" 
                                    class="form-control @error('message') is-invalid @enderror" 
                                    placeholder="Write your message here..." required aria-describedby="messageHelp">{{ old('message', $post->message) }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Current File Display (if exists) -->
                        @if($post->hasFile())
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label fw-medium text-dark">Current File</label>
                                <div class="col-sm-10">
                                    <div class="alert alert-info py-2 px-3 mb-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <div class="d-flex align-items-center text-truncate">
                                            <i class="fas fa-paperclip me-2"></i>
                                            <span class="text-truncate" style="max-width: 70vw;">{{ $post->file_name }}</span>
                                        </div>
                                        <a href="{{ route('posts.download', $post) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-download me-1"></i>Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- File Field -->
                        <div class="row mb-5">
                            <label for="file" class="col-sm-2 col-form-label fw-medium text-dark">File</label>
                            <div class="col-sm-10">
                                <div class="d-flex gap-2 flex-wrap">
                                    <input type="text" class="form-control flex-grow-1" id="fileDisplay" 
                                           placeholder="@if($post->hasFile())Choose new file (optional)@else No file selected @endif" readonly>
                                    <input type="file" class="d-none @error('file') is-invalid @enderror" 
                                           id="file" name="file" accept="*/*" onchange="document.getElementById('fileDisplay').value = this.files.length > 0 ? this.files[0].name : ''">
                                    <button type="button" class="btn btn-outline-secondary px-3 flex-shrink-0" 
                                            onclick="document.getElementById('file').click()">
                                        search
                                    </button>
                                </div>
                                <div class="form-text mt-2 text-muted">
                                    Maximum file size: 10MB. All file types are supported.
                                    @if($post->hasFile())
                                        <br><strong>Note:</strong> Uploading a new file will replace the current file.
                                    @endif
                                </div>
                                @error('file')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                            <button type="submit" class="btn btn-primary px-4">
                                submit
                            </button>
                            <button type="button" class="btn btn-outline-secondary px-4" 
                                    onclick="window.location.href='{{ route('posts.show', $post) }}'">
                                cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('file');
    const fileDisplay = document.getElementById('fileDisplay');
    
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            fileDisplay.value = this.files[0].name;
            fileDisplay.classList.remove('text-muted');
            fileDisplay.classList.add('text-success');
        } else {
            fileDisplay.value = '';
            @if($post->hasFile())
                fileDisplay.placeholder = 'Choose new file (optional)';
            @else
                fileDisplay.placeholder = 'No file selected';
            @endif
            fileDisplay.classList.remove('text-success');
            fileDisplay.classList.add('text-muted');
        }
    });
    
    // Form validation feedback
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const requiredFields = ['name', 'subject', 'message'];
        let isValid = true;
        
        requiredFields.forEach(function(fieldName) {
            const field = document.getElementById(fieldName);
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
        }
    });
    
    // Pre-populate form data display
    const writerField = document.getElementById('name');
    const subjectField = document.getElementById('subject');
    
    // Show current values in a subtle way
    if (writerField.value) {
        writerField.style.fontWeight = '500';
    }
    if (subjectField.value) {
        subjectField.style.fontWeight = '500';
    }
});
</script>

<style>
.form-control {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 0.75rem;
    font-size: 0.95rem;
}

.form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
}

.btn {
    border-radius: 6px;
    font-weight: 500;
    padding: 0.6rem 1.5rem;
    font-size: 0.9rem;
    text-transform: lowercase;
}

.btn-primary {
    background-color: #6c757d;
    border-color: #6c757d;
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

.card {
    border-radius: 12px;
    border: none;
}

.form-label {
    color: #495057;
    font-size: 0.95rem;
}

textarea.form-control {
    resize: vertical;
    min-height: 200px;
}

.alert-info {
    background-color: #e7f3ff;
    border: 1px solid #b8daff;
    border-radius: 8px;
}

.text-muted {
    color: #6c757d !important;
}

.text-success {
    color: #198754 !important;
}

/* Pre-filled form styling */
.form-control[value]:not([value=""]) {
    background-color: #f8f9fa;
}

@media (max-width: 576px) {
    .row.align-items-center {
        align-items: flex-start !important;
    }
    
    .row .col-sm-2 {
        margin-bottom: 0.5rem;
    }
}
</style>
@endsection