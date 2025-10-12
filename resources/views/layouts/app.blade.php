<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Finance Manager')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
        }
        .sidebar { 
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 260px; /* Define a fixed width */
            background: linear-gradient(180deg, #1e40af 0%, #3b82f6 100%);
            box-shadow: 4px 0 20px rgba(30, 64, 175, 0.1);
            z-index: 1000;
            overflow-y: auto; /* Allow sidebar to scroll if its content is long */
        }
        .sidebar a { 
            color: #e0f2fe; 
            text-decoration: none; 
            padding: 12px 20px; 
            display: block; 
            border-radius: 8px;
            margin: 4px 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .sidebar a:hover { 
            background: rgba(255, 255, 255, 0.1); 
            color: white; 
            transform: translateX(4px);
        }
        .sidebar a.active { 
            background: rgba(255, 255, 255, 0.2); 
            color: white; 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .content { 
            min-height: 100vh; 
            background: transparent;
        }
        .status-online { color: #10b981; }
        .status-offline { color: #ef4444; }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(30, 64, 175, 0.1);
        }
        .gradient-text {
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .badge.bg-purple {
            background-color: #8b5cf6 !important;
        }
        .text-purple {
            color: #8b5cf6 !important;
        }
        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.3);
        }
        .table-hover tbody tr:hover {
            background-color: rgba(59, 130, 246, 0.05);
        }
        .form-select:focus, .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            border: none;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #1e40af, #2563eb);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-1px);
        }
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
        }
        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transform: translateY(-1px);
        }
        .btn-outline-danger:hover {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border-color: #ef4444;
            color: white;
        }
        .btn-outline-secondary:hover {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            border-color: #6b7280;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <nav class="col-md-2 d-md-block sidebar">
                <div class="position-sticky pt-4">
                    <div class="px-3 mb-4">
                        <h4 class="text-white fw-bold mb-1">
                            <i class="bi bi-graph-up-arrow me-2"></i>
                            Finance Manager
                        </h4>
                        <p class="text-light opacity-75 small mb-0">Admin Dashboard</p>
                    </div>
                    @yield('sidebar')
                    <div class="px-3 mt-4">
                        <hr class="text-white opacity-25">
                    <form action="{{ route('logout.confirm') }}">
                        @csrf
                            <button type="submit" class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                        </button>
                    </form>
                    </div>
                </div>
            </nav>

            <main class="col-md-10 ms-sm-auto content">
                <div class="p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h1 class="h2 gradient-text fw-bold mb-1">@yield('header')</h1>
                            <p class="text-muted mb-0">Welcome back! Here's what's happening with your finances.</p>
                        </div>
                </div>

                @if(session('success'))
                        <div class="alert alert-success glass-card border-0 mb-4">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                @endif

                @if(session('error'))
                        <div class="alert alert-danger glass-card border-0 mb-4">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                        </div>
                @endif

                @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>