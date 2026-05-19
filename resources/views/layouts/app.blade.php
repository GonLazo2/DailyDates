<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" href="{{ asset('emoticonos/Logo DailyDates.png') }}">

        <title>{{ config('app.name', 'DailyDates') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
            integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkR4j8Wue94pCITsA1gnM2vNhEoYy7hLlQ6A=="
            crossorigin="anonymous"
            referrerpolicy="no-referrer"
        />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .app-shell {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .app-main {
                flex: 1;
            }

            .global-footer {
                background: #c8ccff;
                color: #334155;
                padding: 16px 20px;
                font-size: 0.92rem;
                border-top: 1px solid rgba(99, 102, 241, 0.2);
            }

            .global-footer-content {
                max-width: 1100px;
                margin: 0 auto;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px 24px;
                flex-wrap: wrap;
            }

            .global-footer-links {
                display: flex;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap;
            }

            .global-footer a {
                color: #334155;
                text-decoration: none;
                font-weight: 600;
            }

            .global-footer a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="app-shell bg-gray-100">
            <!-- @include('layouts.navigation') -->

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="app-main">
                @yield('content')
            </main>

            <footer class="global-footer">
                <div class="global-footer-content">
                    <span>© {{ date('Y') }} DailyDates. Todos los derechos reservados.</span>
                    <div class="global-footer-links">
                        <a href="#">Uso de cookies</a>
                        <a href="#">Política de privacidad</a>
                        <a href="#">Términos y condiciones</a>
                        <a href="{{ route('home') }}#contacto">Soporte</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
