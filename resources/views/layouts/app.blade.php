<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Board System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .btn {
            transition: all 0.2s ease-in-out;
        }
        .btn:hover {
            transform: translateY(-1px);
        }
        .post-meta {
            color: #6c757d;
            font-size: 0.9rem;
        }
        .search-form {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
        }
        .file-attachment {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 10px;
            margin-top: 10px;
        }
        .post-content {
            line-height: 1.6;
        }
        .pagination {
            justify-content: center;
        }
        .alert {
            border-radius: 10px;
        }
        .form-control, .form-select {
            border-radius: 8px;
        }
        .btn {
            border-radius: 8px;
        }

    </style>
</head>
<body class="bg-light">
   
   
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('posts.index') }}">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                   
                </ul>
            </div>
        </div>

   
    <main class="container my-4">
       
        @if(session('success'))
        <div class="d-flex justify-content-end">
  <div role="alert">
    <i class="fas fa-check-circle me-2"></i>
    {{ session('success') }}

  </div>
</div>

        @endif

        @if(session('error'))
         <div class="d-flex justify-content-end">
            <div  role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            
            </div>
        </div>
        @endif

        @if($errors->any())
         <div class="d-flex justify-content-end">
            <div  role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
             <div class="d-flex justify-content-end">
        @endif

        @yield('content')
    </main>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>

