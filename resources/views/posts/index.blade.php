@extends('layouts.app')

@section('title', 'Posts - Bulletin System')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            </div>
            <div>
                <div class="card-body ">
                    <form method="GET" action="{{ route('posts.index') }}" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="search_field" class="form-label small text-muted ms-5">Search Field</label>
                            <select  id="search_field" name="search_field">
                                <option value="subject" {{ request('search_field') == 'subject' ? 'selected' : '' }}>Subject</option>
                                <option value="message" {{ request('search_field') == 'message' ? 'selected' : '' }}>Message</option>
                                <option value="name" {{ request('search_field') == 'name' ? 'selected' : '' }}>Writer</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="search" class="form-label small text-muted ms-5">Search Text</label>
                            <input type="text"  id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Enter search term...">
                        </div>
                        
                        <div class="col-sm-2">
                            <button type="submit">
                                <i class="fas fa-search me-2"></i>Search
                            </button>
                        </div>
                        
                        <div></div><div></div><div></div>
                    </form>
                </div>
            </div>
            <div class="d-flex justify-content-end mb-3">
                            <span type="input" class="text-dark">
                                Today {{ $todayCount }} / Total {{ $totalCount }}
                            </span>
                        </div>
            <form id="deleteForm" method="POST" action="{{ route('posts.destroy-multiple') }}">
                @csrf
                @method('DELETE')
                
                @if($posts->count() > 0)
                    <div>
                        <div>
                            <table class="table table-bordered">
                                <thead> 
                                    <tr>
                                        <th style="width: 60px;" class="text-center border">No</th>
                                        <th style="width: 50px;" class="text-center">
                                            <input type="checkbox" class="form-check-input" id="selectAll">
                                        </th>
                                        <th>Subject</th>
                                        <th style="width: 150px;">Writer</th>
                                        <th style="width: 120px;">Date</th>
                                        <th style="width: 80px;" class="text-center">File</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($posts as $index => $post)
                                        <tr>
                                            <td class="text-center text-muted">
                                                {{ ($posts->currentPage() - 1) * $posts->perPage() + $index + 1 }}
                                            </td>
                                            <td class="text-center">
                                                <input type="checkbox" class="form-check-input post-checkbox" 
                                                       name="post_ids[]" value="{{ $post->id }}">
                                            </td>
                                            <td>
                                                <a href="{{ route('posts.show', $post) }}" 
                                                   class="text-decoration-none text-dark fw-medium">
                                                    {{ $post->subject }}
                                                </a>
                                                @if(strlen($post->message) > 100)
                                                    <div class="small text-muted mt-1">
                                                        {{ Str::limit($post->message, 100) }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-muted">{{ $post->name }}</td>
                                            <td class="text-muted small">{{ $post->created_at->format('m/d/Y') }}</td>
                                            <td class="text-center">
                                                @if($post->hasFile())
                                                    <i class="fas fa-file" 
                                                       title="{{ $post->file_name }}" data-bs-toggle="tooltip"></i>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div class="text-dark">
                            <button type="submit" id="deleteSelected" class="text-dark"
                                    onclick="return confirm('You want to delete the information?')" disabled>
                                <i class="fas fa-trash" class="text-dark"></i>Delete
                            </button>
                        </div>
                        
                        <button type="button" class="text-dark" onclick="window.location.href='{{ route('posts.create') }}'">
                            <i class="fas fa-plus me-2"></i>Write
                        </button>
                    </div>

                    <!-- Pagination -->
                    @if($posts->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            <nav aria-label="Posts pagination">
                                <ul class="pagination pagination-sm">
                                    {{-- Previous Page Link --}}
                                    @if ($posts->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">← prev</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $posts->previousPageUrl() }}">← prev</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                                        @if ($page == $posts->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if ($posts->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $posts->nextPageUrl() }}">next →</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">next →</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    @endif

                @else
                    <!-- Empty State -->
                    <div class="text-center py-2">

                        <h6>No results found</h6>
                        <button type="button" class="" onclick="window.location.href='{{ route('posts.create') }}'">
                            <div class=""><i class="fas fa-plus" ></i>Create Post</div>
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllBtn = document.getElementById('selectAll');
    const deleteBtn = document.getElementById('deleteSelected');
    const checkboxes = document.querySelectorAll('.post-checkbox');
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Select All functionality
    selectAllBtn.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateDeleteButton();
    });

    // Update delete button state
    function updateDeleteButton() {
        const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
        const allChecked = checkedCount === checkboxes.length;
        const someChecked = checkedCount > 0;
        
        // Update select all checkbox state
        selectAllBtn.checked = allChecked;
        selectAllBtn.indeterminate = someChecked && !allChecked;
        
        // Update delete button
        deleteBtn.disabled = checkedCount === 0;
        deleteBtn.innerHTML = checkedCount > 0 ? 
            `<i class="fas fa-trash me-1"></i>Delete (${checkedCount})` : 
            '<i class="fas fa-trash me-1"></i>Delete';
    }
 
    // Individual checkbox listeners
    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateDeleteButton);
    });
    
    // Initialize button state
    updateDeleteButton();
});
</script>

<style>
.table th {
    border-top: none;
    font-weight: 600;
    color: #6c757d;
    font-size: 0.875rem;
}

.table td {
    vertical-align: middle;
    border-top: 1px solid #f0f0f0;
}


.card {
    border-radius: 12px;
}

.btn {
    border-radius: 8px;
    font-weight: 500;
}

.badge {
    border-radius: 20px;
}

.pagination .page-link {
    border-radius: 6px;
    margin: 0 2px;
    border: 1px solid #dee2e6;
    color: #6c757d;
}

.pagination .page-item.active .page-link {
    background-color: #D3D3D3;
    border-color: #D3D3D3;
}


.form-select, .form-control {
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.form-select:focus, .form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
}

</style>
@endsection