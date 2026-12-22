<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kelurahan Sirindu - Profil & Informasi Publik')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary: #1e40af; /* Deep blue */
            --primary-light: #3b82f6;
            --primary-dark: #1e3a8a;
            --secondary: #0f172a; /* Slate */
            --bg-color: #f8fafc;
            --text-main: #1e293b;
            --text-light: #64748b;
            --white: #ffffff;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-color);
            background-image: radial-gradient(circle at 15% 50%, rgba(59, 130, 246, 0.08), transparent 25%),
                              radial-gradient(circle at 85% 30%, rgba(59, 130, 246, 0.08), transparent 25%);
            background-attachment: fixed;
            color: var(--text-main);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            color: var(--text-main);
        }

        a {
            text-decoration: none;
            color: var(--primary);
            transition: color 0.3s ease;
        }

        a:hover {
            color: var(--primary-dark);
        }

        .navbar {
            background-color: var(--white);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            height: 80px;
            z-index: 9999;
            transition: all 0.4s ease;
        }

        .navbar-transparent {
            background-color: transparent;
            border-bottom: 1px solid transparent;
            box-shadow: none;
        }

        .navbar.scrolled {
            background-color: var(--white) !important;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05) !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05) !important;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            height: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Outfit', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
        }
        
        .nav-links > li:last-child {
            /* removed margin-left to fix gap */
        }

        .nav-links a {
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        /* Dropdown CSS */
        .dropdown {
            position: relative;
        }
        
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            min-width: 240px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1), inset 0 0 0 1px rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 16px;
            padding: 0.5rem;
            list-style: none;
            z-index: 1000;
            margin-top: 10px;
        }

        .dropdown-menu::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 0;
            width: 100%;
            height: 15px;
            background: transparent;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
            animation: fadeIn 0.2s ease-in-out;
        }

        .dropdown-menu li {
            padding: 0;
        }

        .dropdown-menu a {
            display: block;
            padding: 0.75rem 1.25rem;
            color: var(--primary-dark);
            transition: all 0.3s ease;
            font-size: 0.95rem;
            text-align: left;
            border-radius: 8px;
            margin: 0.2rem 0;
        }

        .dropdown-menu a:hover {
            background-color: var(--primary);
            color: var(--white);
            transform: translateX(5px);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
        }

        .dropdown-icon {
            font-size: 0.6rem;
            margin-left: 4px;
            vertical-align: middle;
            color: inherit;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Main Content */
        main {
            margin-top: 80px; /* offset for fixed navbar */
            min-height: calc(100vh - 80px - 200px);
        }
        
        section {
            padding: 1rem 0;
            scroll-margin-top: 80px;
        }

        /* Footer */
        .footer {
            background-color: var(--text-main);
            color: var(--white);
            padding: 4rem 2rem;
            margin-top: 4rem;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer h3 {
            color: var(--white);
            margin-bottom: 1.5rem;
            font-size: 1.25rem;
        }

        .footer p {
            color: #cbd5e1;
            font-size: 0.95rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: #cbd5e1;
        }

        .footer-links a:hover {
            color: var(--white);
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid #334155;
            color: #94a3b8;
            font-size: 0.875rem;
        }

        /* Utility Classes */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Mobile Menu Toggle Button */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
            z-index: 1001;
        }

        .mobile-menu-btn span {
            display: block;
            width: 25px;
            height: 3px;
            background-color: var(--primary-dark);
            margin: 5px 0;
            transition: 0.4s;
            border-radius: 3px;
        }

        /* Mobile Menu active state (X shape) */
        .mobile-menu-btn.active span:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .mobile-menu-btn.active span:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-btn.active span:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .nav-links {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background-color: var(--white);
                flex-direction: column;
                align-items: flex-start;
                padding: 2rem;
                transition: left 0.4s ease;
                box-shadow: 0 10px 15px rgba(0,0,0,0.05);
                overflow-y: auto;
            }

            .nav-links.active {
                left: 0;
            }

            .nav-links li {
                width: 100%;
                margin-bottom: 1rem;
            }

            .nav-links a.btn-glass, .navbar-transparent:not(.scrolled) .nav-links a.btn-glass {
                color: var(--primary-dark);
                background: transparent;
                border: none;
                padding: 0.5rem 0;
                font-size: 1.1rem;
                display: block;
                width: 100%;
                border-radius: 0;
                box-shadow: none;
            }
            
            .navbar-transparent:not(.scrolled) .nav-links.active a.btn-glass {
                color: var(--primary-dark);
            }

            .dropdown-menu {
                position: static;
                display: none;
                box-shadow: none;
                border: none;
                background: rgba(0,0,0,0.03);
                width: 100%;
                padding: 0.5rem;
                margin-top: 0.5rem;
            }

            .dropdown.active .dropdown-menu {
                display: block;
            }

            .mobile-menu-btn {
                display: block;
            }

            .footer-container {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 0 1.5rem;
            }
            
            .nav-container {
                padding: 0 1rem;
            }
        }


        .btn {
            display: inline-block;
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid var(--border);
            color: var(--text-main);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            font-size: 0.95rem;
        }

        /* Navbar button - Default (Solid) */
        .navbar .nav-links a.btn-glass {
            color: var(--primary-dark);
            background: transparent;
            border: 1px solid rgba(0, 0, 0, 0.2);
            box-shadow: none;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
            padding: 0.45rem 1.15rem;
            border-radius: 50px;
        }

        .navbar .nav-links a.btn-glass:hover {
            background: rgba(37, 99, 235, 0.05);
            border-color: rgba(37, 99, 235, 0.4);
            color: var(--primary);
        }

        /* Transparent state when at top */
        .navbar-transparent:not(.scrolled) .nav-links a.btn-glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            color: var(--white);
        }

        .navbar-transparent:not(.scrolled) .nav-links a.btn-glass:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            color: var(--white);
        }
        
        .navbar .logo {
            color: var(--primary-dark);
            transition: color 0.4s ease;
        }
        
        .navbar-transparent:not(.scrolled) .logo {
            color: var(--white);
        }

        .btn:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: var(--primary);
            border: 1px solid var(--primary-dark);
            color: var(--white);
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.1), 0 2px 4px -1px rgba(37, 99, 235, 0.06);
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            color: var(--white);
            border-color: var(--primary-dark);
        }

        /* Cards */
        .glass-card, .article-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }

        .glass-card:hover, .article-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            background: #ffffff;
        }

        .article-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .article-content {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .official-card {
            text-align: center;
        }
        
        .official-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1.5rem auto;
            border: 3px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        .section-title p {
            color: var(--text-light);
            font-size: 1.125rem;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/chat-widget.css') }}">
    @yield('styles')
</head>
<body>
    <nav class="navbar @yield('navbar_class')">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="logo" style="display: flex; align-items: center; gap: 0.7rem; text-decoration: none;">
                <!-- Menggunakan logo pemerintah daerah (pastikan file logo.png ada di folder public/images) -->
                <img src="{{ asset('images/logo.png') }}" alt="Logo Majene" style="width: 44px; height: auto;">
                <div style="display: flex; flex-direction: column; line-height: 1.15;">
                    <span style="font-size: 1.3rem; font-weight: 800; letter-spacing: -0.5px;">Kelurahan Sirindu</span>
                    <span style="font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.75;">Kab. Majene</span>
                </div>
            </a>
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle Navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="{{ route('home') }}" class="btn btn-glass">Beranda</a></li>
                <li class="dropdown">
                    <a class="btn btn-glass" style="cursor: pointer;">Profil Kelurahan <i class="dropdown-icon">▼</i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('profil') }}">Sejarah & Visi Misi</a></li>
                        <li><a href="{{ route('sotk') }}">Struktur Organisasi (SOTK)</a></li>
                        <li><a href="{{ route('lingkungan') }}">Data Wilayah & Lingkungan</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('kkn') }}" class="btn btn-glass">Profil Mahasiswa KKN</a></li>
                <li class="dropdown">
                    <a class="btn btn-glass" style="cursor: pointer;">Informasi Publik <i class="dropdown-icon">▼</i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('potensi') }}">Potensi & UMKM</a></li>
                        <li><a href="{{ route('berita') }}">Berita & Kegiatan</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer" style="background-color: #0f172a; color: white; padding: 4rem 2rem 2rem; margin-top: auto;">
        <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem; margin-bottom: 3rem;">
            <div>
                <h3 style="margin-bottom: 1.5rem; font-family: 'Outfit', sans-serif; color: white; font-size: 1.5rem;">Peta Lokasi</h3>
                <iframe src="https://www.google.com/maps/embed?pb=!4v1787318101019!6m8!1m7!1s35AjC3tWODBQufu0Fqd1bA!2m2!1d-3.434267995094232!2d118.8759992180122!3f235.73324970413086!4f-10.962232043943771!5f0.7820865974627469" width="100%" height="200" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
            
            <div>
                <h3 style="margin-bottom: 1.5rem; font-family: 'Outfit', sans-serif; color: white; font-size: 1.5rem;">Kontak & Sosial Media</h3>
                <div style="display: flex; flex-direction: column; gap: 1rem; color: #cbd5e1;">
                    <p style="margin: 0; display: flex; align-items: flex-start; gap: 0.75rem;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 0.2rem;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span style="line-height: 1.5;">Jl. Poros Majene-Mamuju KM.23, Kelurahan Sirindu, Kecamatan Pamboang, Kabupaten Majene</span>
                    </p>
                    <p style="margin: 0; display: flex; align-items: center; gap: 0.75rem;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        (021) 1234-5678
                    </p>
                    <p style="margin: 0; display: flex; align-items: center; gap: 0.75rem;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        sirindukelurahan@gmail.com
                    </p>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <a href="https://www.facebook.com/share/1BfQjNW2j8/" target="_blank" style="color: white; text-decoration: none; padding: 0.6rem; background: rgba(255,255,255,0.1); border-radius: 8px; transition: background 0.3s; display: flex; align-items: center; justify-content: center;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'" title="Facebook">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/kelurahansirindu/" target="_blank" style="color: white; text-decoration: none; padding: 0.6rem; background: rgba(255,255,255,0.1); border-radius: 8px; transition: background 0.3s; display: flex; align-items: center; justify-content: center;" onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'" title="Instagram">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://www.youtube.com/@SirinduKelurahan" target="_blank" style="color: white; text-decoration: none; padding: 0.6rem; background: rgba(255,255,255,0.1); border-radius: 8px; transition: background 0.3s; display: flex; align-items: center; justify-content: center;" onmouseover="this.style.background='#ef4444'" onmouseout="this.style.background='rgba(255,255,255,0.1)'" title="YouTube">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <h3 style="margin-bottom: 1.5rem; font-family: 'Outfit', sans-serif; color: white; font-size: 1.5rem;">Statistik Pengunjung</h3>
                @php
                    $todayVisitors = \App\Models\Visitor::whereDate('visit_date', today())->count();
                    $totalVisitors = \App\Models\Visitor::count();
                @endphp
                <div style="background: rgba(255,255,255,0.1); padding: 1.5rem; border-radius: 8px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 0.5rem;">
                        <span style="color: #cbd5e1;">Hari Ini:</span>
                        <span style="font-weight: bold; color: white; font-size: 1.2rem;">{{ number_format($todayVisitors) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #cbd5e1;">Total:</span>
                        <span style="font-weight: bold; color: white; font-size: 1.2rem;">{{ number_format($totalVisitors) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="container" style="text-align: center; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); color: #cbd5e1; font-size: 0.9rem;">
            <p>&copy; {{ date('Y') }} Kelurahan Sirindu. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <!-- AOS Animation Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-out-cubic',
                once: true,
                offset: 50
            });
        });

        window.addEventListener('scroll', function() {
            var navbar = document.querySelector('.navbar');
            if (!navbar.classList.contains('always-solid')) {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
        });

        // Mobile Menu Logic
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.getElementById('navLinks');
        const dropdowns = document.querySelectorAll('.dropdown');

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', function() {
                this.classList.toggle('active');
                navLinks.classList.toggle('active');
                
                // Change navbar background when menu opens at top
                var navbar = document.querySelector('.navbar');
                if (navLinks.classList.contains('active')) {
                    navbar.style.backgroundColor = 'var(--white)';
                    document.querySelector('.navbar .logo').style.color = 'var(--primary-dark)';
                    const spans = mobileMenuBtn.querySelectorAll('span');
                    spans.forEach(span => span.style.backgroundColor = 'var(--primary-dark)');
                } else {
                    navbar.style.backgroundColor = '';
                    document.querySelector('.navbar .logo').style.color = '';
                    const spans = mobileMenuBtn.querySelectorAll('span');
                    spans.forEach(span => span.style.backgroundColor = '');
                }
            });
        }

        // Mobile Dropdown Toggle
        dropdowns.forEach(dropdown => {
            dropdown.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    // Prevent closing if clicking on link inside dropdown menu
                    if (!e.target.closest('.dropdown-menu')) {
                        e.preventDefault();
                        this.classList.toggle('active');
                    }
                }
            });
        });
    </script>
    <script src="{{ asset('js/chat-widget.js') }}"></script>
    @yield('scripts')
</body>
</html>
