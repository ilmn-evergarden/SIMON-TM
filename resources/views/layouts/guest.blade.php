<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $routeName = request()->route() ? request()->route()->getName() : '';
            $pageTitle = match($routeName) {
                'login' => 'Masuk',
                'register' => 'Daftar Akun',
                'password.request' => 'Lupa Password',
                'password.reset' => 'Reset Password',
                'verification.notice' => 'Verifikasi Email',
                default => 'Otentikasi'
            };
        @endphp
        <title>{{ $pageTitle }} - SIMON-TM</title>

        <!-- Favicon -->
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Bootstrap 5.3.3 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        
        <!-- Bootstrap 5.3.3 JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --bg-base: #0d1117;
                --bg-card: #161b22;
                --bg-card-hover: #1f242c;
                --border-color: #30363d;
                --text-main: #f0f6fc;
                --text-muted: #8b949e;
                --blue-primary: #58a6ff;
            }

            body {
                background-color: var(--bg-base) !important;
                color: var(--text-main) !important;
                font-family: 'Plus Jakarta Sans', sans-serif;
            }

            .card-custom {
                background-color: var(--bg-card) !important;
                border: 1px solid var(--border-color) !important;
                border-radius: 16px !important;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4) !important;
            }

            .form-control-custom {
                background-color: var(--bg-base) !important;
                border: 1px solid var(--border-color) !important;
                color: var(--text-main) !important;
            }

            .form-control-custom:focus {
                border-color: var(--blue-primary) !important;
                box-shadow: 0 0 0 3px rgba(88, 166, 255, 0.15) !important;
            }

            .btn-blue-custom {
                background-color: #1f6feb !important;
                border-color: #388bfd !important;
                color: #ffffff !important;
                font-weight: 600;
                border-radius: 8px;
                transition: all 0.2s ease;
            }

            .btn-blue-custom:hover {
                background-color: #1a5fb4 !important;
                border-color: #58a6ff !important;
                color: #ffffff !important;
                transform: translateY(-1px);
            }

            .text-blue-custom {
                color: var(--blue-primary) !important;
            }
            
            .text-muted-custom {
                color: var(--text-muted) !important;
            }

            .border-custom {
                border-color: var(--border-color) !important;
            }
        </style>
    </head>
    <body class="d-flex align-items-center justify-content-center min-vh-100 py-5">
        <div class="container d-flex flex-column align-items-center" style="max-width: 450px;">
            <div class="mb-4 text-center">
                <a href="/">
                    <x-application-logo style="height: 72px; width: 72px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.5);" />
                </a>
                <h4 class="mt-3 fw-bold text-white tracking-wider">SIMON-TM</h4>
            </div>

            <div class="card card-custom w-100 p-4 p-sm-4">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
