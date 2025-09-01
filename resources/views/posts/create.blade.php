@extends('layouts.app')

@section('title', 'Board Write - Bulletin System')

<div class="container py-4">
    <h1 class="mb-4 text-center text-dark">Board Write</h1>

    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" class="mx-auto" style="max-width:600px;">
        @csrf

        <!-- Writer -->
        <div class="mb-3">
            <label for="name" class="form-label text-dark">Writer</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your name" required
                   class="form-control @error('name') is-invalid @enderror" style="color: #000;">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Subject -->
        <div class="mb-3">
            <label for="subject" class="form-label text-dark">Subject</label>
            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Enter post subject" required
                   class="form-control @error('subject') is-invalid @enderror" style="color: #000;">
            @error('subject')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Message -->
        <div class="mb-3">
            <label for="message" class="form-label text-dark">Message</label>
            <textarea id="message" name="message" rows="8" placeholder="Write your message here..." required
                      class="form-control @error('message') is-invalid @enderror" style="color: #000;">{{ old('message') }}</textarea>
            @error('message')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- File Upload -->
        <div class="mb-4">
            <label for="file" class="form-label text-dark">File</label>
            <input type="file" id="file" name="file" accept="*/*" class="form-control @error('file') is-invalid @enderror">
            @error('file')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons -->
        <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
            <button type="submit" class="btn btn-dark w-100 w-sm-auto px-4">Submit</button>
            <button type="button" class="btn btn-outline-dark w-100 w-sm-auto px-4" 
                    onclick="window.location.href='{{ route('posts.index') }}'">Cancel</button>
        </div>
    </form>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('file');
    const fileDisplay = document.getElementById('fileDisplay');
    
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            fileDisplay.value = this.files[0].name;
            fileDisplay.classList.remove('text-muted');
        } else {
            fileDisplay.value = '';
            fileDisplay.placeholder = 'No file selected';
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

.text-muted {
    color: #6c757d !important;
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