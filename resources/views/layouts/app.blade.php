<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Find your bodim') — {{ config('app.name', 'BodimLK') }}</title>

    {{-- Favicon: browser tab එකේ logo එක පෙන්නයි --}}
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 + Leaflet --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --bs-primary: #FF6A00;
            --bs-primary-rgb: 255, 106, 0;
            --brand-orange: #FF6A00;
            --brand-orange-dark: #E65C00;
            --brand-yellow: #FFC107;
            --brand-soft: #FFF4E8;
            --brand-bg: #FFF9F2;
            --brand-text: #1F2937;
            --bs-link-color: #FF6A00;
            --bs-link-hover-color: #E65C00;
        }

        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--brand-bg);
            color: var(--brand-text);

            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
        }


        main {
            flex: 1 0 auto;
        }

        h1, h2, h3, h4, h5, .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
        }

        /* ---------- Navbar ---------- */
        .navbar-custom {
            background: #FFFFFF;
            border-bottom: 1px solid rgba(255, 106, 0, 0.12);
            box-shadow: 0 2px 12px rgba(255, 106, 0, 0.06);
            z-index: 1030;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--brand-orange) !important;
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -0.3px;
        }
        .navbar-brand img {
            height: 42px;
            width: 42px;
            object-fit: contain;
            border-radius: 10px;
            background: #fff;
        }
        .navbar-brand span.brand-lk {
            color: var(--brand-yellow);
            -webkit-text-stroke: 0.3px #E65C00;
        }
        .navbar-custom .nav-link {
            color: #374151 !important;
            font-weight: 500;
            transition: color 0.2s;
        }
        .navbar-custom .nav-link:hover {
            color: var(--brand-orange) !important;
        }

        /* ---------- Buttons ---------- */
        .btn-primary {
            background: var(--brand-orange);
            border-color: var(--brand-orange);
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(255, 106, 0, 0.22);
            transition: all 0.2s;
        }
        .btn-primary:hover, .btn-primary:focus {
            background: var(--brand-orange-dark);
            border-color: var(--brand-orange-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(255, 106, 0, 0.3);
        }
        .btn-outline-primary {
            color: var(--brand-orange);
            border-color: var(--brand-orange);
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-outline-primary:hover {
            background: var(--brand-orange);
            border-color: var(--brand-orange);
            color: #fff;
        }
        .btn-warning {
            background: var(--brand-yellow);
            border-color: var(--brand-yellow);
            color: #1F2937;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-outline-secondary {
            border-radius: 10px;
        }

        /* ---------- Cards ---------- */
        .card {
            border: 1px solid rgba(255, 106, 0, 0.12);
            border-radius: 16px;
            background: #FFFFFF;
            box-shadow: 0 4px 18px rgba(255, 106, 0, 0.06);
        }
        .card:hover {
            box-shadow: 0 8px 24px rgba(255, 106, 0, 0.10);
        }

        /* ---------- Forms ---------- */
        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid #F3E5D8;
            padding: 0.6rem 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand-orange);
            box-shadow: 0 0 0 0.22rem rgba(255, 106, 0, 0.18);
        }
        .form-label {
            font-weight: 600;
            color: #374151;
        }

        /* ---------- Badges ---------- */
        .badge {
            border-radius: 999px;
            padding: 0.45em 0.8em;
            font-weight: 600;
        }
        .badge.bg-success {
            background: #FFC107 !important; 
            color: #1F2937 !important;
        }
        .badge.bg-warning {
            background: #FFE082 !important; 
            color: #7A4B00 !important;
        }
        .badge.bg-danger {
            background: #EF4444 !important;
            color: #fff !important;
        }

        /* ---------- Text / Price accents ---------- */
        .text-primary {
            color: var(--brand-orange) !important;
        }
        .price-tag {
            color: var(--brand-orange);
            font-weight: 700;
            font-size: 1.15rem;
        }
        .rating-star {
            color: var(--brand-yellow);
        }

        /* ---------- Alerts ---------- */
        .alert-success {
            background: #FFF8E1;
            border-color: #FFD54F;
            color: #7A4B00;
            border-radius: 12px;
        }
        .alert-info {
            background: #FFF4E8;
            border-color: #FFCC99;
            color: #8A4200;
            border-radius: 12px;
        }
        .alert-danger {
            border-radius: 12px;
        }

        /* ---------- Footer ---------- */
        .footer-custom {
            margin-top: auto;       
            padding: 2rem 0;
            background: #FFFFFF;
            border-top: 1px solid rgba(255, 106, 0, 0.12);
            color: #6B7280;
            font-size: 0.9rem;
        }
        .footer-custom strong {
            color: var(--brand-orange);
        }
 
      
        html {
            scroll-behavior: smooth;
        }


        section[id] {
            scroll-margin-top: 85px;
        }


        .navbar-custom .nav-link {
            position: relative;
        }
        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            left: 0.5rem;
            right: 0.5rem;
            bottom: 2px;
            height: 2px;
            background: #FF6A00;
            transform: scaleX(0);
            transition: transform 0.2s;
            border-radius: 2px;
        }
        .navbar-custom .nav-link:hover::after {
            transform: scaleX(1);
        }

        
        .navbar-custom .nav-link {
            position: relative;
            font-weight: 500;
        }
        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            left: 0.5rem;
            right: 0.5rem;
            bottom: 2px;
            height: 2.5px;
            background: #FF6A00;
            transform: scaleX(0);
            transition: transform 0.2s ease;
            border-radius: 2px;
        }
        .navbar-custom .nav-link:hover::after,
        .navbar-custom .nav-link.active::after {
            transform: scaleX(1);
        }
        .navbar-custom .nav-link.active {
            color: #FF6A00 !important;
            font-weight: 700 !important;
        }


        .password-wrapper {
            position: relative;
            width: 100%;
        }
        .password-input {
            padding-right: 64px !important;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #FF6A00;
            font-weight: 600;
            font-size: 0.82rem;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            z-index: 10;
        }
        .password-toggle:hover {
            background: #FFF4E8;
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.jpg') }}" alt="BodimLK Logo">
                <span>Bodim<span class="brand-lk">LK</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                {{-- Main section links --}}
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-section-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        id="nav-home" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-section-link" data-section="services"
                        href="{{ route('home') }}#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-section-link" data-section="gallery"
                        href="{{ route('home') }}#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-section-link" data-section="about"
                        href="{{ route('home') }}#about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-section-link" data-section="contact"
                        href="{{ route('home') }}#contact">Contact</a>
                    </li>
                </ul>

                {{-- Auth / Role links --}}
                <ul class="navbar-nav align-items-lg-center gap-1">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                            href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm px-3 ms-2" href="{{ route('register') }}">Register</a>
                        </li>
                    @else
                        @if(auth()->user()->isSeeker())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('seeker.visits') ? 'active' : '' }}"
                                href="{{ route('seeker.visits') }}">My Visits</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('seeker.saved') ? 'active' : '' }}"
                                href="{{ route('seeker.saved') }}">Saved</a>
                            </li>
                        @endif

                        @if(auth()->user()->isOwner())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('owner.listings.*') ? 'active' : '' }}"
                                href="{{ route('owner.listings.index') }}">My Listings</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('owner.requests*') ? 'active' : '' }}"
                                href="{{ route('owner.requests') }}">Requests</a>
                            </li>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                                href="{{ route('admin.dashboard') }}">🛡️ Admin Panel</a>
                            </li>
                        @endif

                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle fw-semibold {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                            data-bs-toggle="dropdown" href="#">
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius:12px;">
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('profile.*') ? 'fw-bold text-primary' : '' }}"
                                    href="{{ route('profile.edit') }}">Profile</a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="container py-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success shadow-sm">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger shadow-sm">⚠️ {{ session('error') }}</div>
        @endif

        @hasSection('content')
            @yield('content')
        @else
            {{ $slot ?? '' }}
        @endif
    </main>

    {{-- Footer --}}
    <footer class="footer-custom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo.jpg') }}" alt="BodimLK" height="28" width="28" style="border-radius:6px;">
                <span><strong>BodimLK</strong> — Find your boarding place easily in Sri Lanka.</span>
                <span>Created By V.P.J. Tharanga</span>
            </div>
            <div>© {{ date('Y') }} BodimLK. All rights reserved.</div>
        </div>
    </footer>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Hide';
            } else {
                input.type = 'password';
                btn.textContent = 'Show';
            }
        }

        (function () {
            const sectionLinks = document.querySelectorAll('.nav-section-link');
            const homeLink = document.getElementById('nav-home');

            function highlightByHash() {
                if (window.location.pathname !== '/' && window.location.pathname !== '/index.php') return;

                const hash = window.location.hash.replace('#', '');
                if (!hash) {
                    if (homeLink) {
                        sectionLinks.forEach(l => l.classList.remove('active'));
                        homeLink.classList.add('active');
                    }
                    return;
                }

                sectionLinks.forEach(link => {
                    if (link.dataset.section === hash) {
                        sectionLinks.forEach(l => l.classList.remove('active'));
                        link.classList.add('active');
                    }
                });
            }

            sectionLinks.forEach(link => {
                link.addEventListener('click', function () {
                    sectionLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            window.addEventListener('hashchange', highlightByHash);
            document.addEventListener('DOMContentLoaded', highlightByHash);
            highlightByHash();
        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')
</body>
</html>