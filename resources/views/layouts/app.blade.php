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
            width: 260px;
            max-width: 260px;
            min-width: 260px;
            background: linear-gradient(180deg, #1e40af 0%, #3b82f6 100%);
            box-shadow: 4px 0 20px rgba(30, 64, 175, 0.1);
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }
        .sidebar.collapsed {
            transform: translateX(-260px);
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
            margin-left: 260px;
            transition: margin-left 0.3s ease;
        }
        .content.expanded {
            margin-left: 0;
        }
        .toggle-sidebar-btn {
            position: fixed;
            top: 50%;
            left: 260px;
            transform: translateY(-50%);
            z-index: 1001;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            border: none;
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .toggle-sidebar-btn:hover {
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        }
        .toggle-sidebar-btn.sidebar-collapsed {
            left: 0px;
            transform: translateY(-50%);
        }
        .toggle-sidebar-btn.sidebar-collapsed:hover {
            transform: translateY(-50%) scale(1.1);
        }
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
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

        /* Mobile responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-260px);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .content {
                margin-left: 0 !important;
            }
            .toggle-sidebar-btn {
                left: 20px;
                top: 20px;
                transform: translateY(0);
            }
            .toggle-sidebar-btn:hover {
                transform: scale(1.1);
            }
            .toggle-sidebar-btn.sidebar-collapsed {
                left: 20px;
                transform: translateY(0);
            }
            .toggle-sidebar-btn.sidebar-collapsed:hover {
                transform: scale(1.1);
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <!-- Sidebar Overlay for mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Toggle Button -->
        <button class="toggle-sidebar-btn" id="toggleSidebar" aria-label="Toggle Sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>

        <div class="row g-0">
            <nav class="col-md-2 d-md-block sidebar" id="sidebar">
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

            <main class="col-md-10 ms-sm-auto content" id="mainContent">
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
    
    <script>
        // Sidebar toggle functionality
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleIcon = toggleBtn.querySelector('i');

        // Check if user preference exists in localStorage
        const sidebarState = localStorage.getItem('sidebarCollapsed');
        if (sidebarState === 'true' && window.innerWidth > 768) {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('expanded');
            toggleBtn.classList.add('sidebar-collapsed');
            toggleIcon.classList.replace('bi-list', 'bi-layout-sidebar');
        }

        toggleBtn.addEventListener('click', function() {
            const isMobile = window.innerWidth <= 768;
            
            if (isMobile) {
                // Mobile behavior: show/hide sidebar with overlay
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                
                if (sidebar.classList.contains('show')) {
                    toggleIcon.classList.replace('bi-list', 'bi-x-lg');
                } else {
                    toggleIcon.classList.replace('bi-x-lg', 'bi-list');
                }
            } else {
                // Desktop behavior: collapse/expand sidebar
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
                toggleBtn.classList.toggle('sidebar-collapsed');
                
                if (sidebar.classList.contains('collapsed')) {
                    toggleIcon.classList.replace('bi-list', 'bi-layout-sidebar');
                    localStorage.setItem('sidebarCollapsed', 'true');
                } else {
                    toggleIcon.classList.replace('bi-layout-sidebar', 'bi-list');
                    localStorage.setItem('sidebarCollapsed', 'false');
                }
            }
        });

        // Close sidebar when clicking overlay (mobile)
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            toggleIcon.classList.replace('bi-x-lg', 'bi-list');
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                overlay.classList.remove('show');
                sidebar.classList.remove('show');
                toggleIcon.classList.remove('bi-x-lg');
                
                // Restore desktop state
                if (localStorage.getItem('sidebarCollapsed') === 'true') {
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('expanded');
                    toggleBtn.classList.add('sidebar-collapsed');
                    toggleIcon.classList.add('bi-layout-sidebar');
                } else {
                    toggleIcon.classList.add('bi-list');
                }
            } else {
                // Mobile: reset to default state
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
                toggleBtn.classList.remove('sidebar-collapsed');
                toggleIcon.classList.remove('bi-layout-sidebar');
                toggleIcon.classList.add('bi-list');
            }
        });
    </script>

    @yield('scripts')
</body>
</html>