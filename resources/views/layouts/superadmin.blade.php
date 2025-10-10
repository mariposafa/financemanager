<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SuperAdmin Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pastel-orange': {
                            50: '#fef7ed',
                            100: '#fdedd3',
                            200: '#fbd7a5',
                            300: '#f8b86d',
                            400: '#f59432',
                            500: '#f27c0a',
                            600: '#e35f00',
                            700: '#bc4a06',
                            800: '#963a0c',
                            900: '#7a300d',
                        },
                        'soft-gray': {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    },
                    fontFamily: {
                        'futura': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 5px rgba(242, 124, 10, 0.3)' },
                            '100%': { boxShadow: '0 0 20px rgba(242, 124, 10, 0.6)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #fef7ed 0%, #fdedd3 50%, #fbd7a5 100%);
        }
        .sidebar-gradient {
            background: linear-gradient(180deg, #7a300d 0%, #963a0c 50%, #bc4a06 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(242, 124, 10, 0.15);
        }
        .status-online { color: #10b981; }
        .status-offline { color: #ef4444; }
    </style>
</head>
<body class="gradient-bg min-h-screen font-futura">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <nav class="sidebar-gradient w-64 shadow-2xl">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-pastel-orange-200 rounded-xl flex items-center justify-center">
                        <i class="bi bi-shield-check text-pastel-orange-800 text-xl"></i>
                    </div>
                    <h1 class="text-white text-xl font-bold">SuperAdmin</h1>
                </div>
                
                <nav class="space-y-2">
                    @yield('sidebar')
                </nav>
                
                <div class="mt-8 pt-6 border-t border-pastel-orange-300">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 text-white bg-red-500 hover:bg-red-600 rounded-xl transition-all duration-300 hover:shadow-lg">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <div class="p-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-soft-gray-800 mb-2">@yield('header')</h1>
                    <div class="w-20 h-1 bg-gradient-to-r from-pastel-orange-400 to-pastel-orange-600 rounded-full"></div>
                </div>

                <!-- Alerts -->
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-700 rounded-xl animate-fade-in">
                        <div class="flex items-center">
                            <i class="bi bi-check-circle-fill mr-2"></i>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-100 border border-red-300 text-red-700 rounded-xl animate-fade-in">
                        <div class="flex items-center">
                            <i class="bi bi-exclamation-triangle-fill mr-2"></i>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <!-- Content -->
                <div class="animate-fade-in">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
