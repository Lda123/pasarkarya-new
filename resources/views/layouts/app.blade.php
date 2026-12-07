<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PasarKarya')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --pk-primary: #0f1b38;
            --pk-secondary: #f36b21;
            --pk-light-blue: #a8d0e6;
        }

        html {
            font-size: clamp(14px, calc(0.875rem + 0.25vw), 16px);
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f9fb;
        }

        h1 {
            font-size: clamp(1.6rem, 4vw, 2.5rem);
        }

        h2 {
            font-size: clamp(1.4rem, 3.2vw, 2rem);
        }

        .topbar {
            background: var(--pk-primary);
            color: #fff;
            font-size: .8rem;
        }

        .topbar .container {
            flex-wrap: wrap;
            gap: .25rem 1rem;
        }

        .navbar-pk {
            background: #ffffff;
            border-bottom: 1px solid #eee;
            transition: all 0.4s ease;
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .navbar-pk .nav-link {
            font-weight: 600;
            color: #333;
            transition: color 0.3s;
        }

        .navbar-pk .nav-link:hover {
            color: var(--pk-secondary);
        }

        .user-greeting {
            color: #6c757d;
            transition: color 0.4s ease;
        }

        .navbar-brand img {
            height: 55px;
            width: auto;
            object-fit: contain;
            transition: filter 0.4s ease;
        }

        .brand-text {
            font-weight: 800;
            font-size: clamp(1.15rem, 2.8vw, 1.6rem);
            color: var(--pk-primary);
            transition: color 0.4s ease;
            letter-spacing: -0.5px;
        }

        .navbar-pk.scrolled {
            background: linear-gradient(90deg, var(--pk-primary), #1e3a6e) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            padding-top: 10px;
            padding-bottom: 10px;
            border-bottom: none;
        }

        .navbar-pk.scrolled .nav-link { color: #ffffff; }
        .navbar-pk.scrolled .nav-link:hover { color: var(--pk-secondary); }
        .navbar-pk.scrolled .user-greeting { color: #ffffff !important; }
        .navbar-pk.scrolled .brand-text { color: #ffffff; }
        .navbar-pk.scrolled .navbar-brand img { filter: brightness(0) invert(1); }
        
        .navbar-pk.scrolled .btn-outline-secondary {
            color: #fff;
            border-color: #fff;
        }
        .navbar-pk.scrolled .btn-outline-secondary:hover {
            background: #fff;
            color: var(--pk-primary);
        }

        .navbar-pk.scrolled .navbar-toggler { border-color: rgba(255, 255, 255, 0.5); }
        .navbar-pk.scrolled .navbar-toggler-icon { filter: brightness(0) invert(1); }

        .btn-pk {
            background: var(--pk-primary);
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            border: none;
        }
        .btn-pk:hover { background: #081124; color: #fff; }

        .btn-accent {
            background: var(--pk-secondary);
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            border: none;
        }
        .btn-accent:hover { background: #d95a16; color: #fff; }

        .btn-cart-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--pk-primary);
            color: #fff;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            text-decoration: none;
            transition: 0.3s ease;
            flex-shrink: 0;
        }
        .btn-cart-circle:hover {
            background: #1e3a6e;
            color: #fff;
            transform: scale(1.08);
        }

        .text-accent { color: var(--pk-secondary); }
        .text-primary-pk { color: var(--pk-primary); }

        .hero {
            background: #f4f7f9;
            padding: 60px 0;
            border-bottom: 1px solid #eaeaea;
        }
        .hero h1 { font-weight: 800; font-size: clamp(1.75rem, 5vw, 2.8rem); color: var(--pk-primary); }
        .hero .highlight { color: var(--pk-secondary); }

        .category-circle {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            overflow: hidden;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            border: 2px solid #eee;
            transition: .3s;
        }
        .category-circle:hover { border-color: var(--pk-primary); transform: scale(1.05); }
        .category-circle img { width: 65%; height: 65%; object-fit: contain; }

        .product-card {
            border: 1px solid #eee;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            transition: .2s;
        }
        .product-card:hover {
            box-shadow: 0 8px 20px rgba(15, 27, 56, 0.1);
            transform: translateY(-3px);
            border-color: var(--pk-primary);
        }
        .product-card img { height: clamp(130px, 18vw, 180px); object-fit: cover; width: 100%; }

        .product-detail .product-image-frame {
            min-height: clamp(280px, 30vw, 400px);
        }

        .cart-item-actions {
            width: 170px;
            min-width: 170px;
        }

        .badge-pk { background: var(--pk-secondary); font-size: .7rem; }

        .promo-banner {
            background: linear-gradient(90deg, var(--pk-primary), #1e3a6e);
            color: #fff;
            border-radius: 16px;
        }

        .footer-pk { background: var(--pk-primary); color: #cfd8e3; }
        .footer-pk a { color: #cfd8e3; text-decoration: none; }
        .footer-pk a:hover { color: var(--pk-secondary); }

        @media (max-width: 991.98px) {
            .navbar-pk .navbar-nav {
                gap: .25rem !important;
            }

            .navbar-pk .navbar-collapse > .d-flex {
                flex-wrap: wrap;
                justify-content: flex-start;
                margin-top: .75rem;
            }
        }

        @media (max-width: 575.98px) {
            .btn-lg,
            .input-group-lg > .form-control,
            .input-group-lg > .input-group-text {
                font-size: 1rem;
                padding: .375rem .75rem;
            }

            .modal .modal-header {
                padding: .75rem 1rem;
            }

            .modal .modal-title {
                font-size: 1rem;
            }

            .modal .modal-body {
                min-height: 0;
                max-height: calc(100vh - 10rem);
                max-height: calc(100dvh - 10rem);
                overflow-y: auto;
                font-size: .9rem;
            }

            .modal .modal-body.p-4 {
                padding: 1rem !important;
            }

            .modal .modal-body h4 {
                font-size: 1.15rem;
            }

            .modal .modal-body h5 {
                font-size: 1rem;
            }

            .modal .modal-body h6 {
                font-size: .925rem;
            }

            .modal .modal-body > .bi-exclamation-triangle,
            .modal .modal-body > .bi-question-circle {
                font-size: 2.25rem !important;
            }

            .modal .modal-body > img {
                max-height: 65vh !important;
                max-height: 65dvh !important;
            }

            .modal .modal-footer {
                flex-wrap: wrap;
                gap: .5rem;
                padding: .75rem 1rem !important;
            }

            .modal .modal-footer > * {
                margin: 0;
            }

            .modal .modal-footer .btn {
                font-size: .875rem;
                padding: .375rem .75rem !important;
            }

            .topbar .container {
                justify-content: center !important;
                text-align: center;
            }

            .navbar-pk {
                padding-top: 8px;
                padding-bottom: 8px;
            }

            .navbar-brand img {
                height: 42px;
            }

            .hero {
                padding: 38px 0;
            }

            .cart-item-actions {
                width: 100%;
                min-width: 0;
            }
        }
    </style>
</head>

<body>

    {{-- TOPBAR --}}
    <div class="topbar py-1">
        <div class="container d-flex justify-content-between">
            <span><i class="bi bi-truck me-1"></i> Gratis ongkir min. Rp150.000</span>
            <span><i class="bi bi-shield-check me-1"></i> Transaksi aman & terpercaya</span>
            <span><i class="bi bi-headset me-1"></i> Dukungan 24/7</span>
        </div>
    </div>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-pk sticky-top" id="mainNavbar">
        <div class="container">

            {{-- LOGO --}}
            @php
                $routeHome = auth()->check() ? route(auth()->user()->role . '.dashboard') : route('home');
            @endphp
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ $routeHome }}">
                <img src="{{ asset('images/logo-icon.png') }}" alt="PasarKarya Icon">
                <span class="brand-text mt-1">PasarKarya</span>
            </a>

            {{-- Mobile toggler --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Navbar menu --}}
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto gap-3">
                    
                    {{-- ========================================== --}}
                    {{-- MENU GUEST (BELUM LOGIN) --}}
                    {{-- ========================================== --}}
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('catalog') }}">Katalog</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('tentang') }}">Tentang</a></li>
                    @endguest

                    {{-- ========================================== --}}
                    {{-- MENU PEMBELI (BERANDA DIHAPUS) --}}
                    {{-- ========================================== --}}
                    @auth
                        @if(auth()->user()->role === 'pembeli')
                            <li class="nav-item"><a class="nav-link" href="{{ route('pembeli.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('catalog') }}">Katalog</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('tentang') }}">Tentang</a></li>
                        @endif

                        {{-- ========================================== --}}
                        {{-- MENU MAHASISWA --}}
                        {{-- ========================================== --}}
                        @if(auth()->user()->role === 'mahasiswa')
                            <li class="nav-item"><a class="nav-link" href="{{ route('mahasiswa.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('mahasiswa.produk.index') }}">Produk Saya</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('mahasiswa.pesanan.index') }}">Pesanan Masuk</a></li>
                        @endif

                        {{-- ========================================== --}}
                        {{-- MENU ADMIN --}}
                        {{-- ========================================== --}}
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.produk.index') }}">Verifikasi Produk</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.produk.all') }}">Kelola Produk</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.kategori.index') }}">Kategori</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.aktivitas.index') }}">Log Aktivitas</a></li>
                        @endif
                    @endauth
                </ul>

                {{-- Tombol Kanan --}}
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <span class="user-greeting small d-none d-lg-block me-2">Halo, {{ auth()->user()->nama }}</span>

                        {{-- Profil (Hanya Mahasiswa & Pembeli) --}}
                        @if(auth()->user()->role !== 'admin')
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm fw-bold">
                                <i class="bi bi-person-circle me-1"></i> Profil
                            </a>
                        @endif

                        {{-- Keranjang (Hanya Pembeli) --}}
                        @if(auth()->user()->role === 'pembeli')
                            <a href="{{ route('pembeli.keranjang.index') }}" class="btn-cart-circle" title="Keranjang Belanja">
                                <i class="bi bi-cart3"></i>
                            </a>
                        @endif

                        {{-- Logout --}}
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button class="btn btn-accent btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm fw-bold px-3">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-accent btn-sm px-3">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main>
        @if(session()->has('success') || session()->has('error'))
            @php($isSuccess = session()->has('success'))
            <div class="container mt-3">
                <div class="alert alert-{{ $isSuccess ? 'success' : 'danger' }} alert-dismissible fade show" role="alert">
                    <i class="bi {{ $isSuccess ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' }} me-2"></i>
                    {{ session($isSuccess ? 'success' : 'error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- FOOTER (Disederhanakan) --}}
    <footer class="footer-pk pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row g-4">
                {{-- Brand --}}
                <div class="col-md-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="{{ asset('images/logo-icon.png') }}" alt="Logo PK" style="height: 40px; filter: brightness(0) invert(1);">
                        <h5 class="fw-bold text-white mb-0">PasarKarya</h5>
                    </div>
                    <p class="small pe-md-4">Wadah hasil karya mahasiswa yang masih layak digunakan. Dibuat untuk mempermudah jual-beli produk kreatif secara langsung (COD).</p>
                </div>

                {{-- Navigasi --}}
                <div class="col-md-3">
                    <h6 class="text-white fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('catalog') }}"><i class="bi bi-chevron-right me-1"></i> Katalog Produk</a></li>
                        <li class="mb-2"><a href="{{ route('tentang') }}"><i class="bi bi-chevron-right me-1"></i> Tentang Kami</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}"><i class="bi bi-chevron-right me-1"></i> Masuk / Daftar</a></li>
                    </ul>
                </div>

                {{-- Kontak --}}
                <div class="col-md-4">
                    <h6 class="text-white fw-bold mb-3">Hubungi Kami</h6>
                    <p class="small mb-2"><i class="bi bi-envelope me-2"></i> info@pasarkarya.test</p>
                    <p class="small mb-2"><i class="bi bi-telephone me-2"></i> 0812-0000-0000</p>
                    <p class="small"><i class="bi bi-geo-alt me-2"></i> Surabaya, Jawa Timur</p>
                </div>
            </div>
            
            <hr class="border-secondary mt-4 mb-3">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="small mb-0 text-center text-md-start">&copy; {{ date('Y') }} PasarKarya. Project Ujikom BNSP.</p>
                <p class="small mb-0 text-center text-md-end">Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> menggunakan Laravel 11</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', function () {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>