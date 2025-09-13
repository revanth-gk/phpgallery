<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #000; /* Black background */
            color: #fff; /* White text */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; /* Full viewport height */
            margin: 0;
        }
        .container {
            text-align: center;
            padding: 2rem;
            border-radius: 0.5rem;
            background-color: rgba(255, 255, 255, 0.05); /* Slightly transparent background */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 400px;
        }
        .logo {
            margin-bottom: 2rem;
        }
        .logo img {
            width: 256px; /* Adjust logo size */
            height: 256px;
        }
        .auth-buttons a {
            display: inline-block;
            background-color: #ff2d20; /* Laravel red */
            color: #fff;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            text-decoration: none;
            font-weight: 600;
            margin: 0 0.5rem;
            transition: background-color 0.3s ease;
        }
        .auth-buttons a:hover {
            background-color: #e02c20; /* Darker red on hover */
        }
        .auth-buttons a.login-btn {
            background-color: #4a5568; /* Dark gray for Login */
        }
        .auth-buttons a.login-btn:hover {
            background-color: #2d3748; /* Darker gray on hover */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <x-application-logo class="w-64 h-64 fill-current text-white" />
        </div>

        <div class="auth-buttons">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="login-btn">Log in</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
</body>
</html>