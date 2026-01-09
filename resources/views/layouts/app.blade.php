<!DOCTYPE html>
<html lang="en">
@stack('styles')  
   <style>
/* ========== FINAL FIX UNTUK HILANGKAN RUANG KOSONG ========== */

/* Sidebar atau offcanvas yang mungkin tersisa */
aside,
.offcanvas,
.offcanvas-backdrop,
.offcanvas-start {
    display: none !important;
    width: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    visibility: hidden !important;
}

/* Hilangkan sisa layout offset */
body, main, .app-content, .content-wrapper {
    margin-left: 0 !important;
    padding-left: 0 !important;
    max-width: 100% !important;
}

/* Hapus area kosong yang muncul di kiri atau tengah */
.container,
.container-fluid,
.row,
.col,
main {
    min-height: auto !important;
    height: auto !important;
}

/* Kalau ada area abu-abu kosong di kanan */
body {
    background-color: #f8f9fa !important;
    overflow-x: hidden !important;
}
</style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Finance Manager')</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico?v=2') }}" type="image/x-icon">


    <style>
/* ============================
   GLOBAL BASE STYLES
============================ */
body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    min-height: 100vh;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
}

/* ============================
   SIDEBAR STYLING
============================ */
.sidebar {
    position: fixed !important;
    top: 0;
    left: 0;
    bottom: 0;
    width: 260px;
    background: linear-gradient(180deg, #1e40af 0%, #3b82f6 100%);
    box-shadow: 4px 0 20px rgba(30, 64, 175, 0.1);
    z-index: 1000 !important;
    overflow-y: auto;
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
    transform: translateX(4px);
}
.sidebar a.active {
    background: rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* ============================
   MAIN CONTENT
============================ */
.content {
    margin-left: 260px;
    min-height: 100vh;
    transition: margin-left 0.3s ease;
}

/* ============================
   CARDS / LAYOUTS
============================ */
.glass-card {
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 8px 32px rgba(30,64,175,0.1);
    position: relative !important;
    z-index: 1 !important;
}

.gradient-text {
    background: linear-gradient(135deg, #1e40af, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* ============================
   MODAL FIXES - SUPER IMPORTANT
============================ */
.modal-backdrop.show {
    opacity: 0.6 !important;
    background-color: rgba(0,0,0,0.55) !important;
    z-index: 5000 !important;
}

.modal {
    z-index: 5050 !important;
}

.modal-dialog {
    z-index: 5100 !important;
}

.modal-content {
    background: #fff !important;
    border-radius: 12px !important;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    position: relative !important;
    z-index: 5200 !important;
}

.modal-body {
    max-height: 70vh !important;
    overflow-y: auto !important;
}

/* ============================
   BUTTONS & UTILITIES
============================ */
button.toggle-sidebar-btn {
    position: fixed;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    z-index: 1100;
    background: #3b82f6;
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}

button.toggle-sidebar-btn:hover {
    background: #1e40af;
    transform: translateY(-50%) scale(1.05);
}

/* ============================
   RESPONSIVE FIX
============================ */
@media (max-width: 768px) {
    .sidebar {
        width: 220px;
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    .sidebar.show {
        transform: translateX(0);
    }
    .content {
        margin-left: 0;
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
                    </div>

                    {{-- Sidebar links --}}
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
                            <p class="text-muted mb-0">@yield('subheader', "Welcome back!")</p>
                        </div>
                    </div>

                    {{-- Flash messages --}}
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

                    {{-- Page content --}}
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('mainContent');
const overlay = document.getElementById('sidebarOverlay');
const toggleIcon = toggleBtn.querySelector('i');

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
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
        toggleIcon.classList.toggle('bi-x-lg');
    } else {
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

overlay.addEventListener('click', function() {
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
    toggleIcon.classList.remove('bi-x-lg');
    toggleIcon.classList.add('bi-list');
});

window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        overlay.classList.remove('show');
        sidebar.classList.remove('show');
        toggleIcon.classList.remove('bi-x-lg');
    } else {
        sidebar.classList.remove('collapsed');
        mainContent.classList.remove('expanded');
        toggleBtn.classList.remove('sidebar-collapsed');
        toggleIcon.classList.remove('bi-layout-sidebar');
        toggleIcon.classList.add('bi-list');
    }
});

/* ✅ FIX: Modal always on top of sidebar */
document.addEventListener('shown.bs.modal', function (event) {
    const modal = event.target;
    modal.style.zIndex = 5200;
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) backdrop.style.zIndex = 5000;
});
</script>

@stack('scripts')
@yield('scripts')

</body>
</html>
