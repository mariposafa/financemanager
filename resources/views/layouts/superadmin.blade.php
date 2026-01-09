<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SuperAdmin Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico?v=2') }}" type="image/x-icon">

    <style>
        body {
            background: radial-gradient(circle at top left, #1e1b4b, #111827);
            color: #e2e8f0;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: rgba(17, 24, 39, 0.9);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255,255,255,0.08);
            padding: 2rem 1.2rem;
            display: flex;
            flex-direction: column;
        }

        .sidebar h3 {
            color: #a78bfa;
            font-weight: 700;
            text-align: center;
            margin-bottom: 2rem;
        }

        .content {
            margin-left: 270px;
            padding: 2.5rem;
            transition: margin 0.3s ease;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
        }

        .card-hover:hover {
            transform: translateY(-3px);
            transition: 0.3s;
            box-shadow: 0 8px 25px rgba(99,102,241,0.3);
        }

        .gradient-text {
            background: linear-gradient(90deg, #6366f1, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        /* === PERBAIKI TEKS BUTTON YANG TIDAK TERLIHAT === */

/* Pastikan semua teks tombol terlihat putih solid */
button, 
button span, 
.btn, 
.btn span {
    color: #ffffff !important;
    font-weight: 600;
    text-shadow: 0 0 4px rgba(255,255,255,0.25);
}

/* Efek hover glowing ungu */
button.bg-gradient-purple:hover,
button.bg-purple-500:hover,
button.bg-purple-600:hover {
    box-shadow: 0 0 15px rgba(139, 92, 246, 0.5);
    transform: translateY(-1px);
    transition: all 0.25s ease-in-out;
}

/* Kalau teks di tombol pakai <span> dari Tailwind, pastikan tetap kelihatan */
button span {
    background: none !important;
    -webkit-text-fill-color: #fff !important;
}

/* === FIX TEKS DI MODAL PUTIH BIAR KELIATAN === */
.modal-content {
    background: #ffffff !important; /* biar modal tetap putih bersih */
    color: #1e1e2f !important; /* teks jadi abu tua, kontras */
}

/* Judul modal */
.modal-title,
.modal-header h5 {
    color: #1f1f3b !important;
    font-weight: 700;
}

/* Label input di dalam modal */
.modal-body label {
    color: #4b5563 !important; /* abu tua */
    font-weight: 600;
}

/* Tombol Cancel biar kelihatan */
.modal-footer button[type="button"] {
    color: #6b7280 !important;
    font-weight: 600;
}

.modal-footer button[type="button"]:hover {
    color: #374151 !important;
}

    </style>
    
    @yield('styles')
</head>
<body>
    <div class="sidebar">
        <div class="flex items-center justify-center mb-8 gap-2">
            <i class="bi bi-shield-lock-fill text-purple-400" style="font-size: 1.8rem; transform: translateY(2px);"></i>
            <h3 class="text-[1.6rem] font-bold text-purple-400 m-0 leading-tight">SuperAdmin</h3>
        </div>
        @yield('sidebar')
    </div>

    <div class="content">
        <h4 class="gradient-text mb-6">@yield('header')</h4>
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
