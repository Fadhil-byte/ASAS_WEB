<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameStore - @yield('title', 'Home')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dark-bg': '#0f172a',
                        'primary': '#3b82f6',
                        'secondary': '#64748b',
                        'accent': '#f97316'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-down': 'slideDown 0.4s ease-out',
                        'zoom-in': 'zoomIn 0.6s ease-out'
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes zoomIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .gradient-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .hover-scale {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="gradient-bg text-white font-sans min-h-screen">
    <!-- Navbar -->
    <nav class="glass-effect shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-3xl font-bold text-accent hover:text-orange-400 transition">
                    <i class="fas fa-gamepad mr-2"></i>GameStore
                </a>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-secondary hover:text-white transition font-medium">
                        Store
                    </a>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-secondary hover:text-white transition font-medium">
                                Admin Dashboard
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- Auth Links -->
                <div class="flex items-center space-x-4">
                    @auth
                        <span class="text-sm text-secondary hidden md:block">Hi, {{ Auth::user()->name }}</span>
                        <a href="{{ route('profile.edit') }}" class="bg-primary hover:bg-blue-600 px-4 py-2 rounded-lg text-white transition">
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg text-white transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-secondary hover:text-white transition font-medium">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-accent hover:bg-orange-600 px-6 py-2 rounded-lg text-white transition">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="glass-effect mt-12 py-8">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-bold text-white mb-4">GameStore</h3>
                    <p class="text-secondary">Your ultimate destination for discovering and exploring amazing games.</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-secondary hover:text-accent transition">Store</a></li>
                        <li><a href="#" class="text-secondary hover:text-accent transition">New Releases</a></li>
                        <li><a href="#" class="text-secondary hover:text-accent transition">Top Sellers</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white mb-4">Support</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-secondary hover:text-accent transition">Help Center</a></li>
                        <li><a href="#" class="text-secondary hover:text-accent transition">Contact Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 text-center text-secondary">
                &copy; 2024 GameStore. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>