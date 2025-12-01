<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                background: linear-gradient(135deg, #1e293b, #0f172a);
                font-family: 'Inter', sans-serif;
            }

            .card {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            }

            .card-header {
                font-size: 1.5rem;
                font-weight: 600;
                color: #f97316;
            }

            .logo {
                animation: fadeIn 0.5s ease-in-out;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: scale(0.9);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }
        </style>
    </head>
    <body class="text-gray-200">
        <div class="min-h-screen flex flex-col items-center justify-center">
            <!-- Logo -->
            <div class="mb-8 logo">
                <a href="/" class="text-4xl font-bold text-orange-500 hover:text-orange-400 transition">
                    <i class="fas fa-gamepad"></i> GameStore
                </a>
            </div>

            <!-- Card -->
            <div class="w-full sm:max-w-md px-8 py-6 card rounded-lg">
                <div class="card-header text-center mb-6">
                    Welcome
                </div>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
