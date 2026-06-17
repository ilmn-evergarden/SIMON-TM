<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $routeName = request()->route() ? request()->route()->getName() : '';
            $pageTitle = match($routeName) {
                'dashboard' => 'Dashboard',
                'admin.dashboard' => 'Dashboard Admin',
                'admin.queues.index' => 'Kelola Antrean',
                'customer.dashboard' => 'Dashboard Pelanggan',
                'queues.create' => 'Ambil Antrean',
                'queues.index' => 'Daftar Antrean',
                'queues.show' => 'Detail Antrean',
                'queues.edit' => 'Edit Antrean',
                'profile.edit' => 'Profil Saya',
                default => 'Dashboard'
            };
        @endphp
        <title>{{ $pageTitle }} - SIMON-TM</title>

        <!-- Favicon -->
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap 5.3.3 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        
        <!-- Bootstrap 5.3.3 JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Netlify Custom Dark Stylesheet (CSS Override) -->
        <style>
            :root {
                --bg-base: #0d1117;
                --bg-card: #161b22;
                --bg-card-hover: #1f242c;
                --border-color: #30363d;
                --text-main: #f0f6fc;
                --text-muted: #8b949e;
                
                --blue-primary: #58a6ff;
                --blue-bg: rgba(56, 139, 253, 0.1);
                --blue-border: rgba(56, 139, 253, 0.25);
                
                --amber-primary: #d29922;
                --amber-bg: rgba(210, 153, 34, 0.1);
                --amber-border: rgba(210, 153, 34, 0.25);
                
                --emerald-primary: #3fb950;
                --emerald-bg: rgba(63, 185, 80, 0.1);
                --emerald-border: rgba(63, 185, 80, 0.25);
            }

            body {
                background-color: var(--bg-base) !important;
                color: var(--text-main) !important;
                font-family: 'figtree', sans-serif;
            }

            /* Navbar styling */
            .navbar-custom {
                background-color: var(--bg-card) !important;
                border-bottom: 1px solid var(--border-color) !important;
            }

            .navbar-custom .navbar-brand {
                font-weight: 800;
                color: #ffffff !important;
            }

            .navbar-custom .nav-link {
                color: var(--text-muted) !important;
                font-weight: 500;
                font-size: 0.875rem;
            }

            .navbar-custom .nav-link:hover,
            .navbar-custom .nav-link.active {
                color: #ffffff !important;
            }

            .navbar-custom .dropdown-menu {
                background-color: var(--bg-card) !important;
                border: 1px solid var(--border-color) !important;
            }

            .navbar-custom .dropdown-item {
                color: var(--text-muted) !important;
                font-size: 0.875rem;
            }

            .navbar-custom .dropdown-item:hover {
                background-color: var(--bg-card-hover) !important;
                color: #ffffff !important;
            }

            /* Card overrides */
            .card-custom {
                background-color: var(--bg-card) !important;
                border: 1px solid var(--border-color) !important;
                border-radius: 12px !important;
            }

            .card-custom .card-header {
                border-bottom: 1px solid var(--border-color) !important;
            }

            .border-custom {
                border-color: var(--border-color) !important;
            }

            /* Custom text sizes & tracking */
            .tracking-wider {
                letter-spacing: 0.05em;
            }

            /* Custom text colors */
            .text-blue-custom {
                color: var(--blue-primary) !important;
            }

            /* Button Custom overrides */
            .btn-blue-custom {
                background-color: #1f6feb !important;
                border-color: #388bfd !important;
                color: #ffffff !important;
                font-weight: 600;
                border-radius: 8px;
            }

            .btn-blue-custom:hover {
                background-color: #1a5fb4 !important;
                border-color: #58a6ff !important;
                color: #ffffff !important;
            }

            /* Custom Table overrides */
            .table-custom {
                background-color: transparent !important;
            }

            .table-custom th {
                background-color: var(--bg-base) !important;
                border-bottom: 1px solid var(--border-color) !important;
                color: var(--text-muted) !important;
                font-size: 10px;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                font-weight: 700;
            }

            .table-custom td {
                background-color: var(--bg-card) !important;
                border-bottom: 1px solid rgba(48, 54, 61, 0.4) !important;
                color: #c9d1d9 !important;
                vertical-align: middle;
            }

            .table-custom tr:hover td {
                background-color: var(--bg-card-hover) !important;
            }

            /* Badges Custom overrides */
            .badge-waiting-custom {
                background-color: var(--amber-bg) !important;
                color: var(--amber-primary) !important;
                border: 1px solid var(--amber-border) !important;
                padding: 0.25em 0.6em !important;
                font-size: 9px !important;
                border-radius: 4px !important;
            }

            .badge-processing-custom {
                background-color: var(--blue-bg) !important;
                color: var(--blue-primary) !important;
                border: 1px solid var(--blue-border) !important;
                padding: 0.25em 0.6em !important;
                font-size: 9px !important;
                border-radius: 4px !important;
            }

            .badge-completed-custom {
                background-color: var(--emerald-bg) !important;
                color: var(--emerald-primary) !important;
                border: 1px solid var(--emerald-border) !important;
                padding: 0.25em 0.6em !important;
                font-size: 9px !important;
                border-radius: 4px !important;
            }

            /* Action Buttons custom styling */
            .btn-action-custom {
                padding: 4px 8px !important;
                font-size: 10px !important;
                font-weight: 600 !important;
                border-radius: 6px !important;
                line-height: 1.2 !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 4px !important;
                transition: all 0.2s ease-in-out !important;
                border: 1px solid transparent !important;
            }

            .btn-action-custom:disabled {
                opacity: 0.6 !important;
                cursor: not-allowed !important;
            }


            /* Manage button icons hover */
            .hover-text-amber:hover {
                color: var(--amber-primary) !important;
                background-color: var(--amber-bg) !important;
            }
            .hover-text-blue:hover {
                color: var(--blue-primary) !important;
                background-color: var(--blue-bg) !important;
            }
            .hover-text-emerald:hover {
                color: var(--emerald-primary) !important;
                background-color: var(--emerald-bg) !important;
            }

            /* Toast container */
            .fixed-toast {
                position: fixed;
                bottom: 20px;
                right: 20px;
                background-color: var(--bg-card);
                border: 1px solid var(--border-color);
                padding: 12px 24px;
                border-radius: 12px;
                z-index: 1050;
                opacity: 0;
                transform: translateY(10px);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .fixed-toast.show {
                opacity: 1;
                transform: translateY(0);
            }
        </style>
        
        <!-- Prevent back button caching after logout -->
        <script>
            window.addEventListener('pageshow', function (event) {
                if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                    window.location.reload();
                }
            });
        </script>
    </head>
    <body class="font-sans antialiased text-slate-100 bg-[#0d1117]">
        <div class="min-h-screen bg-[#0d1117]">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-[#161b22] border-b border-[#30363d]">
                    <div class="max-w-7xl mx-auto py-3 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
