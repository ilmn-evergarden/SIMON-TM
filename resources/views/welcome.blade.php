<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda - SIMON-TM</title>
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

        .header-custom {
            background-color: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
        }

        .card-custom {
            background-color: var(--bg-card) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 16px !important;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .card-custom:hover {
            transform: translateY(-2px);
            border-color: #8b949e !important;
        }

        .btn-blue-custom {
            background-color: #1f6feb !important;
            border-color: #388bfd !important;
            color: #ffffff !important;
            font-weight: 700;
        }

        .btn-blue-custom:hover {
            background-color: #1a5fb4 !important;
            border-color: #58a6ff !important;
            color: #ffffff !important;
        }

        .border-custom {
            border-color: var(--border-color) !important;
        }

        .text-blue-custom {
            color: var(--blue-primary) !important;
        }

        .tracking-tight {
            letter-spacing: -0.025em;
        }

        .tracking-wider {
            letter-spacing: 0.05em;
        }

        .max-w-2xl {
            max-width: 650px !important;
        }

        /* Mobile overrides */
        @media (max-width: 768px) {
            .header-custom .container-xl {
                flex-direction: column;
                gap: 0.75rem;
                text-align: center;
            }
            .header-custom nav {
                justify-content: center;
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .display-5 {
                font-size: 1.75rem !important;
            }
            .lead {
                font-size: 0.95rem !important;
            }
            .card-custom {
                padding: 1.5rem !important;
            }
        }
    </style>
</head>
<body class="d-flex flex-column h-100 antialiased">

    <!-- Header / Navigation -->
    <header class="header-custom py-3">
        <div class="container-xl d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo.jpg') }}" alt="SIMON-TM Logo" style="height: 36px; width: 36px; border-radius: 6px;">
                <span class="h4 fw-bold tracking-wider text-white mb-0 text-uppercase">SIMON-TM</span>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold">Portal Antrean</span>
            </div>
            
            <nav class="d-flex align-items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-light btn-sm fw-semibold border-custom px-3">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link text-muted hover-text-light fw-semibold small">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-blue-custom btn-sm px-3">
                                Daftar Akun
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-shrink-0 d-flex align-items-center py-5">
        <div class="container-xl py-4">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <!-- Hero Text -->
                    <h1 class="display-5 fw-bold text-white mb-3 tracking-tight">
                        Pantau & Ambil Antrean Servis Kendaraan Secara Digital
                    </h1>
                    <p class="lead text-muted max-w-2xl mx-auto mb-0">
                        Sistem informasi antrean bengkel SIMON-TM memudahkan Anda mendaftarkan servis kendaraan secara online dan memantau antrean secara real-time.
                    </p>
                </div>
            </div>

            <!-- Action Cards Grid -->
            <div class="row g-4 justify-content-center">
                <!-- Card 1: Customer Portal -->
                <div class="col-md-6 col-lg-5">
                    <div class="card card-custom h-100 p-4 d-flex flex-column justify-content-between">
                        <div class="mb-4">
                            <h3 class="h5 fw-bold text-white mb-2">Portal Pelanggan</h3>
                            <p class="text-muted small mb-0" style="line-height: 1.6;">
                                Daftarkan kendaraan Anda untuk servis berkala, isi keluhan secara mendetail, dan peroleh nomor tiket antrean langsung tanpa perlu antre fisik di lokasi.
                            </p>
                        </div>
                        <div>
                            @auth
                                <a href="{{ route('queues.create') }}" class="btn btn-blue-custom px-4 py-2 small w-100">
                                    Ambil Nomor Antrean &rarr;
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-blue-custom px-4 py-2 small w-100">
                                    Masuk & Ambil Antrean &rarr;
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Card 2: Queue Monitor Board -->
                <div class="col-md-6 col-lg-5">
                    <div class="card card-custom h-100 p-4 d-flex flex-column justify-content-between">
                        <div class="mb-4">
                            <h3 class="h5 fw-bold text-white mb-2">Layar Monitor Antrean</h3>
                            <p class="text-muted small mb-0" style="line-height: 1.6;">
                                Lihat urutan antrean aktif dan monitor antrean yang sedang dikerjakan mekanik saat ini. Didesain untuk layar pajangan bengkel atau monitor publik.
                            </p>
                        </div>
                        <div>
                            <a href="http://127.0.0.1:5500/netlify-frontend/index.html" target="_blank" class="btn btn-outline-light border-custom px-4 py-2 small w-100">
                                Buka Layar Monitor &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features Summary -->
            <div class="row text-center mt-5 pt-4 border-top border-custom">
                <div class="col-12 col-sm-4 mb-4 mb-sm-0">
                    <span class="d-block h3 fw-bold text-white mb-1">100%</span>
                    <span class="text-uppercase tracking-wider small text-muted fw-semibold" style="font-size: 10px;">Real-time update</span>
                </div>
                <div class="col-12 col-sm-4 mb-4 mb-sm-0">
                    <span class="d-block h3 fw-bold text-white mb-1">Mudah</span>
                    <span class="text-uppercase tracking-wider small text-muted fw-semibold" style="font-size: 10px;">Tanpa antre fisik</span>
                </div>
                <div class="col-12 col-sm-4">
                    <span class="d-block h3 fw-bold text-white mb-1">Terbuka</span>
                    <span class="text-uppercase tracking-wider small text-muted fw-semibold" style="font-size: 10px;">Akses API Publik</span>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="footer mt-auto py-4 border-top border-custom text-center text-muted small bg-dark-subtle">
        <div class="container-xl">
            &copy; 2026 SIMON-TM Bengkel Servis Kendaraan.
        </div>
    </footer>

</body>
</html>
