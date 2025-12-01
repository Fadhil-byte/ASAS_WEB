<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #1e293b, #0f172a);
                color: #f8fafc;
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
            }

            .container {
                text-align: center;
                max-width: 800px;
                padding: 2rem;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border-radius: 1rem;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            }

            .container h1 {
                font-size: 3rem;
                font-weight: 700;
                margin-bottom: 1rem;
                background: linear-gradient(90deg, #f97316, #ea580c);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .container p {
                font-size: 1.25rem;
                color: #cbd5e1;
                margin-bottom: 2rem;
            }

            .container a {
                display: inline-block;
                padding: 0.75rem 1.5rem;
                font-size: 1rem;
                font-weight: 600;
                color: #fff;
                background: linear-gradient(90deg, #3b82f6, #2563eb);
                border-radius: 0.5rem;
                text-decoration: none;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .container a:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 15px rgba(59, 130, 246, 0.3);
            }

            .links {
                margin-top: 2rem;
                display: flex;
                justify-content: center;
                gap: 1rem;
            }

            .links a {
                color: #94a3b8;
                font-weight: 500;
                text-decoration: none;
                transition: color 0.3s ease;
            }

            .links a:hover {
                color: #f97316;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Welcome to Laravel</h1>
            <p>Laravel is a web application framework with expressive, elegant syntax. Start building your next great project today.</p>
            @if (Route::has('login'))
                <div>
                    @auth
                        <a href="{{ url('/dashboard') }}">Go to Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" style="margin-left: 1rem;">Register</a>
                        @endif
                    @endauth
                </div>
            @endif
            <div class="links">
                <a href="https://laravel.com/docs" target="_blank">Documentation</a>
                <a href="https://laracasts.com" target="_blank">Laracasts</a>
                <a href="https://laravel-news.com" target="_blank">Laravel News</a>
            </div>
        </div>
    </body>
</html>
