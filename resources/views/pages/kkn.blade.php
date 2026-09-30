@extends('layouts.main')

@section('title', 'Program Kerja KKN - Kelurahan Sirindu')
@section('navbar_class', 'navbar-transparent')

@section('styles')
    <style>
        /* Full Width Hero Section */
        .page-hero {
            height: 50vh;
            min-height: 500px;
            background-image: url('{{ asset('images/kkn/Profil Mahasiswa KKN.png') }}'), radial-gradient(circle at 70% 30%, #1e40af 0%, #0f172a 45%, #020617 100%);
            background-size: 65% auto, cover;
            background-repeat: no-repeat, no-repeat;
            background-position: center, center;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin-bottom: 5rem;
        }

        .page-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
        }

        .page-hero-content {
            position: relative;
            z-index: 1;
            padding: 0 2rem;
        }

        .page-hero h1 {
            font-size: 3.5rem;
            color: white;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .page-hero p {
            font-size: 1.15rem;
            color: rgba(255, 255, 255, 0.9);
            max-width: 700px;
            margin: 0 auto;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        /* Proker Utama Section */
        .proker-utama {
            margin-bottom: 4rem;
        }

        .proker-utama-card {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.08), inset 0 0 0 1px rgba(255, 255, 255, 0.5);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .proker-utama-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.4) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
        }

        .proker-utama-icon {
            width: 86px;
            height: 86px;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            color: white;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 12px 30px rgba(16, 185, 129, 0.4), inset 0 2px 0 rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 1;
        }

        .proker-utama-icon::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 28px;
            background: linear-gradient(135deg, #10b981, #047857);
            filter: blur(14px);
            opacity: 0.5;
            z-index: -1;
        }

        .proker-utama-icon svg {
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
            position: relative;
            z-index: 2;
        }

        .proker-utama-title {
            font-size: 2rem;
            color: var(--text-main);
            margin-bottom: 1rem;
        }

        .proker-utama-desc {
            color: var(--text-light);
            font-size: 1.1rem;
            max-width: 800px;
            line-height: 1.8;
        }

        /* Tim Mahasiswa Section */
        .mahasiswa-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2.5rem;
            margin-bottom: 4rem;
        }

        .mahasiswa-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.25, 1, 0.5, 1);
            display: flex;
            flex-direction: column;
            position: relative;
            cursor: pointer;
            border: 1px solid rgba(0, 0, 0, 0.02);
        }

        .mahasiswa-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.12);
        }

        .kkn-image-wrapper {
            position: relative;
            width: 100%;
            height: 380px;
            overflow: hidden;
        }

        .mahasiswa-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            transition: transform 0.8s cubic-bezier(0.25, 1, 0.5, 1);
        }

        .mahasiswa-card:hover .mahasiswa-photo {
            transform: scale(1.08);
        }

        .kkn-image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 65%;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.7) 40%, rgba(15, 23, 42, 0) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2rem;
            z-index: 2;
        }

        .mahasiswa-divisi {
            align-self: flex-start;
            background: var(--primary);
            color: white;
            padding: 0.4rem 1.2rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.75rem;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
            transform: translateY(10px);
            opacity: 0.9;
            transition: all 0.4s ease;
        }

        .mahasiswa-card:hover .mahasiswa-divisi {
            transform: translateY(0);
            opacity: 1;
        }

        .mahasiswa-name {
            font-size: 1.6rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.25rem;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .mahasiswa-nim {
            font-size: 0.9rem;
            color: #cbd5e1;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .mahasiswa-content {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            flex: 1;
            background: #ffffff;
            position: relative;
            z-index: 3;
        }

        .proker-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #64748b;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .proker-title {
            font-size: 1.15rem;
            color: #0f172a;
            font-weight: 800;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .btn-detail-proker {
            margin-top: auto;
            background: transparent;
            color: var(--primary);
            padding: 0;
            border: none;
            font-size: 0.95rem;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: gap 0.3s ease;
        }

        .btn-detail-proker svg {
            transition: transform 0.3s ease;
        }

        .mahasiswa-card:hover .btn-detail-proker {
            gap: 1rem;
            color: var(--primary-dark);
        }

        /* Proker Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.active {
            display: flex;
            opacity: 1;
        }

        .modal-container {
            background: var(--white);
            border-radius: 24px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            transform: translateY(30px) scale(0.95);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-overlay.active .modal-container {
            transform: translateY(0) scale(1);
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #f1f5f9;
            color: #64748b;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            z-index: 10;
        }

        .modal-close:hover {
            background: #e2e8f0;
            color: #0f172a;
            transform: rotate(90deg);
        }

        .modal-header {
            padding: 2.5rem 2.5rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .modal-header h3 {
            color: var(--primary-dark);
            font-size: 1.5rem;
            margin: 0;
            line-height: 1.4;
            font-weight: 800;
            padding-right: 2rem;
        }

        .modal-body {
            padding: 2.5rem;
        }

        .modal-image-placeholder {
            width: 100%;
            height: 250px;
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .modal-image-placeholder:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .modal-content-text {
            color: var(--text-main);
            line-height: 1.7;
            font-size: 1.05rem;
        }

        /* ── Social Media Bar (below card) ── */
        .sosmed-bar {
            display: flex;
            gap: 0.5rem;
            margin-top: 1.25rem;
            padding-top: 1.25rem;
            border-top: 1px solid #f1f5f9;
            align-items: center;
        }

        .sosmed-label {
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            margin-right: 0.25rem;
        }

        .sosmed-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #64748b;
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            flex-shrink: 0;
        }

        .sosmed-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.1);
        }

        .sosmed-btn.ig:hover {
            background: #e1306c;
            border-color: #e1306c;
            color: #fff;
        }

        .sosmed-btn.li:hover {
            background: #0077b5;
            border-color: #0077b5;
            color: #fff;
        }

        .sosmed-btn.gh:hover {
            background: #0d1117;
            border-color: #0d1117;
            color: #fff;
        }

        .sosmed-btn.tt:hover {
            background: #010101;
            border-color: #010101;
            color: #fff;
        }

        .sosmed-btn.tw:hover {
            background: #1da1f2;
            border-color: #1da1f2;
            color: #fff;
        }


        /* ── KKN Hero Social Media ── */
        .hero-socials {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .hero-socials-label {
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.5);
            margin-right: 0.25rem;
        }

        .hero-social-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 1.1rem;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 50px;
            color: #fff;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 700;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            letter-spacing: 0.2px;
        }

        .hero-social-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            color: #fff;
        }

        /* ── Mobile Responsive Overrides ── */
        @media (max-width: 768px) {
            .page-hero-content {
                padding-top: 70px;
                /* Menurunkan posisi blok teks yang lebih tinggi karena paragraf panjang + tombol sosmed */
            }

            .page-hero h1 {
                font-size: 3rem;
                /* Diperkecil sedikit agar tidak menabrak batas layar */
            }

            .page-hero {
                min-height: 500px;
                background-size: 95% auto, cover;
                background-position: center bottom, center;
            }

            .hero-socials {
                margin-top: 1.5rem;
                gap: 0.5rem;
            }

            .hero-social-btn {
                padding: 0.5rem 0.8rem;
                font-size: 0.75rem;
            }

            .proker-utama-card {
                padding: 2rem 1.5rem;
            }

            .proker-utama-title {
                font-size: 1.5rem;
            }

            .proker-utama-desc {
                font-size: 1rem;
            }

            .mahasiswa-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <div style="overflow-x: hidden; width: 100%; margin-top: -80px;">
        <!-- Full Width Hero Background -->
        <div class="page-hero">
            <div class="page-hero-content">
                <h1>Mahasiswa KKN</h1>
                <p>Informasi Program Kerja Utama dan Program Kerja Individu dari Tim Mahasiswa Kuliah Kerja Nyata Tematik
                    (KKN-T) Gelombang 116 Universitas Hasanuddin di Kelurahan Sirindu.</p>
                <div class="hero-socials">
                    <span class="hero-socials-label">Ikuti Kami :</span>
                    <a href="https://www.instagram.com/kknt116_sirindu/" target="_blank" class="hero-social-btn"
                        title="Instagram">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                        Instagram
                    </a>
                    <a href="https://www.tiktok.com/@kknt116_sirindu" target="_blank" class="hero-social-btn"
                        title="TikTok">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.2 8.2 0 004.78 1.52V6.75a4.85 4.85 0 01-1.01-.06z" />
                        </svg>
                        TikTok
                    </a>
                </div>
            </div>
        </div>

        <div class="container" style="position: relative;">

            <!-- PROKER UTAMA -->
            <section class="proker-utama" data-aos="fade-up">
                <div class="section-title">
                    <h2>Program Kerja Utama</h2>
                    <p>Program unggulan yang dilaksanakan secara berkelompok</p>
                </div>

                <div class="proker-utama-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="proker-utama-icon">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2v10c0 5.5-4.5 10-10 10Z"></path>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                        </svg>
                    </div>
                    <h3 class="proker-utama-title">Sosialisasi, Edukasi, dan Implementasi Lubang Sampah Organik</h3>
                    <p class="proker-utama-desc">
                        Program ini merupakan upaya meningkatkan kepedulian masyarakat terhadap kebersihan lingkungan dengan
                        memperkenalkan komposter sebagai solusi pengelolaan sampah organik. Sampah yang sebelumnya dibuang
                        akan diolah menjadi pupuk kompos yang dapat dimanfaatkan untuk tanaman pekarangan maupun lahan
                        pertanian.
                    </p>

                    <!-- Carousel Gambar Dokumentasi Proker Utama -->
                    <div class="proker-carousel"
                        style="margin-top: 2rem; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); position: relative;">
                        <!-- Slides Wrapper -->
                        <div class="carousel-inner" id="prokerCarouselInner"
                            style="display: flex; transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1); width: 100%;">
                            <!-- Slide 1 -->
                            <div class="carousel-item" style="min-width: 100%;">
                                <img src="{{ asset('images/kkn/proker/DokumentasiProkerUtama1.jpg') }}"
                                    alt="Dokumentasi Proker Utama 1"
                                    style="width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block;">
                            </div>
                            <!-- Slide 2 -->
                            <div class="carousel-item" style="min-width: 100%;">
                                <img src="{{ asset('images/kkn/proker/DokumentasiProkerUtama2.jpg') }}"
                                    alt="Dokumentasi Proker Utama 2"
                                    style="width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block;">
                            </div>
                            <!-- Slide 3 -->
                            <div class="carousel-item" style="min-width: 100%;">
                                <img src="{{ asset('images/kkn/proker/DokumentasiProkerUtama3.jpg') }}"
                                    alt="Dokumentasi Proker Utama 3"
                                    style="width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block;">
                            </div>
                        </div>

                        <!-- Navigation Arrows -->
                        <button class="carousel-btn prev-btn" onclick="moveCarousel(-1)"
                            style="position: absolute; top: 50%; left: 15px; transform: translateY(-50%); background: rgba(255, 255, 255, 0.85); border: none; width: 44px; height: 44px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.15); z-index: 10; transition: all 0.3s;"
                            onmouseover="this.style.background='#ffffff'; this.style.transform='translateY(-50%) scale(1.05)';"
                            onmouseout="this.style.background='rgba(255, 255, 255, 0.85)'; this.style.transform='translateY(-50%) scale(1)';">
                            <svg width="22" height="22" fill="none" stroke="#1e40af" stroke-width="2.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 18l-6-6 6-6"></path>
                            </svg>
                        </button>
                        <button class="carousel-btn next-btn" onclick="moveCarousel(1)"
                            style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); background: rgba(255, 255, 255, 0.85); border: none; width: 44px; height: 44px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.15); z-index: 10; transition: all 0.3s;"
                            onmouseover="this.style.background='#ffffff'; this.style.transform='translateY(-50%) scale(1.05)';"
                            onmouseout="this.style.background='rgba(255, 255, 255, 0.85)'; this.style.transform='translateY(-50%) scale(1)';">
                            <svg width="22" height="22" fill="none" stroke="#1e40af" stroke-width="2.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 18l6-6-6-6"></path>
                            </svg>
                        </button>

                        <!-- Indicators / Lines -->
                        <div class="carousel-indicators"
                            style="position: absolute; bottom: 15px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; z-index: 10;">
                            <span class="carousel-dot active" onclick="currentSlide(0)"
                                style="width: 25px; height: 5px; background: white; border-radius: 4px; cursor: pointer; opacity: 1; transition: all 0.3s ease; box-shadow: 0 1px 3px rgba(0,0,0,0.4);"></span>
                            <span class="carousel-dot" onclick="currentSlide(1)"
                                style="width: 10px; height: 5px; background: white; border-radius: 4px; cursor: pointer; opacity: 0.5; transition: all 0.3s ease; box-shadow: 0 1px 3px rgba(0,0,0,0.4);"></span>
                            <span class="carousel-dot" onclick="currentSlide(2)"
                                style="width: 10px; height: 5px; background: white; border-radius: 4px; cursor: pointer; opacity: 0.5; transition: all 0.3s ease; box-shadow: 0 1px 3px rgba(0,0,0,0.4);"></span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- PROFIL & PROKER INDIVIDU -->
            <section class="tim-kkn">
                <div class="section-title" data-aos="fade-up">
                    <h2>Profil & Proker Individu</h2>
                    <p>Mengenal lebih dekat Tim KKN-T 116 Unhas beserta program kerja masing-masing (6 Proker Individu)</p>
                </div>

                <div class="mahasiswa-grid">

                    <!-- Mahasiswa 1 -->
                    <div class="mahasiswa-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="kkn-image-wrapper">
                            <img src="{{ asset('images/kkn/Alif.jpg') }}" alt="Foto Koordinator" class="mahasiswa-photo">
                            <div class="kkn-image-overlay">
                                <div class="mahasiswa-divisi">Koordinator</div>
                                <h3 class="mahasiswa-name">Muhammad Alif Anshar</h3>
                                <div class="mahasiswa-nim">D121231097 &bull; Teknik Informatika</div>

                            </div>
                        </div>
                        <div class="mahasiswa-content">
                            <div class="proker-label">Program Kerja Individu</div>
                            <h4 class="proker-title">Pengembangan Chatbot AI Sebagai Media Informasi Digital Kelurahan
                                Sirindu</h4>
                            <button class="btn-detail-proker" onclick="openProkerModal(this)"
                                data-image="{{ asset('images/kkn/proker/ProkerAlif.jpeg') }}">
                                Lihat Detail
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5l7 7-7 7"></path>
                                </svg>
                            </button>
                            <div class="proker-desc-hidden" style="display: none;">
                                <p>Pembuatan sistem informasi desa untuk mendigitalisasi layanan administrasi persuratan
                                    bagi warga, sehingga pelayanan kelurahan menjadi lebih cepat, efisien, dan transparan.
                                </p>
                            </div>
                            <div class="sosmed-bar">
                                <span class="sosmed-label">Sosial</span>
                                <a href="https://www.instagram.com/_alf44_/" target="_blank" class="sosmed-btn ig"
                                    title="Instagram"><svg width="15" height="15" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                    </svg></a>
                                <a href="https://github.com/alifanshar" target="_blank" class="sosmed-btn gh"
                                    title="GitHub"><svg width="15" height="15" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                                    </svg></a>
                                <a href="https://www.linkedin.com/in/muhammadalifanshar/" target="_blank"
                                    class="sosmed-btn li" title="LinkedIn"><svg width="15" height="15"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                    </svg></a>
                            </div>
                        </div>
                    </div>

                    <!-- Mahasiswa 2 -->
                    <div class="mahasiswa-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="kkn-image-wrapper">
                            <img src="{{ asset('images/kkn/Tiara.jpg') }}" alt="Foto Anggota" class="mahasiswa-photo">
                            <div class="kkn-image-overlay">
                                <div class="mahasiswa-divisi">Sekretaris</div>
                                <h3 class="mahasiswa-name">Mutiara Putri Nirmala</h3>
                                <div class="mahasiswa-nim">B011231288 &bull; Ilmu Hukum</div>

                            </div>
                        </div>
                        <div class="mahasiswa-content">
                            <div class="proker-label">Program Kerja Individu</div>
                            <h4 class="proker-title">Hukum atau Hoaks? Edukasi Hukum Interaktif (Melalui Analisis Studi
                                Kasus) Bagi Pemuda Kelurahan</h4>
                            <button class="btn-detail-proker" onclick="openProkerModal(this)"
                                data-image="{{ asset('images/kkn/proker/ProkerTiara.jpg') }}">
                                Lihat Detail
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5l7 7-7 7"></path>
                                </svg>
                            </button>
                            <div class="proker-desc-hidden" style="display: none;">
                                <p>Memberikan edukasi kepada masyarakat mengenai pentingnya taat membayar Pajak Bumi dan
                                    Bangunan (PBB) beserta implikasi hukumnya untuk menunjang pembangunan kelurahan.</p>
                            </div>
                            <div class="sosmed-bar">
                                <span class="sosmed-label">Sosial</span>
                                <a href="https://www.instagram.com/mutiaraa.ptriii/" target="_blank"
                                    class="sosmed-btn ig" title="Instagram"><svg width="15" height="15"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                    </svg></a>
                                <a href="#" target="_blank" class="sosmed-btn tt" title="TikTok"><svg
                                        width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.2 8.2 0 004.78 1.52V6.75a4.85 4.85 0 01-1.01-.06z" />
                                    </svg></a>
                                <a href="https://www.linkedin.com/in/mutiara-putri-nirmala-234119337/" target="_blank"
                                    class="sosmed-btn li" title="LinkedIn"><svg width="15" height="15"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                    </svg></a>
                            </div>
                        </div>
                    </div>

                    <!-- Mahasiswa 3 -->
                    <div class="mahasiswa-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="kkn-image-wrapper">
                            <img src="{{ asset('images/kkn/Rini.jpg') }}" alt="Foto Anggota" class="mahasiswa-photo">
                            <div class="kkn-image-overlay">
                                <div class="mahasiswa-divisi">Bendahara</div>
                                <h3 class="mahasiswa-name">Rini Astuti</h3>
                                <div class="mahasiswa-nim">F061231059 &bull; Ilmu Sejarah</div>

                            </div>
                        </div>
                        <div class="mahasiswa-content">
                            <div class="proker-label">Program Kerja Individu</div>
                            <h4 class="proker-title">Massulekka, Edukasi Sejarah Mandar dari Lensa Budaya dan Agama</h4>
                            <button class="btn-detail-proker" onclick="openProkerModal(this)"
                                data-image="{{ asset('images/kkn/proker/ProkerRini.jpg') }}">
                                Lihat Detail
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5l7 7-7 7"></path>
                                </svg>
                            </button>
                            <div class="proker-desc-hidden" style="display: none;">
                                <p>Mengumpulkan dan mendigitalisasi arsip-arsip sejarah pembentukan Kelurahan Sirindu agar
                                    memori kolektif masyarakat tetap terjaga untuk generasi mendatang.</p>
                            </div>
                            <div class="sosmed-bar">
                                <span class="sosmed-label">Sosial</span>
                                <a href="https://www.instagram.com/rini_astuti13/" target="_blank" class="sosmed-btn ig"
                                    title="Instagram"><svg width="15" height="15" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                    </svg></a>
                                <a href="#" target="_blank" class="sosmed-btn tt" title="TikTok"><svg
                                        width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.2 8.2 0 004.78 1.52V6.75a4.85 4.85 0 01-1.01-.06z" />
                                    </svg></a>
                                <a href="https://linkedin.com/in/" target="_blank" class="sosmed-btn li"
                                    title="LinkedIn"><svg width="15" height="15" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                    </svg></a>
                            </div>
                        </div>
                    </div>

                    <!-- Mahasiswa 6 -->
                    <div class="mahasiswa-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="kkn-image-wrapper">
                            <img src="{{ asset('images/kkn/Citra.jpg') }}" alt="Foto Anggota" class="mahasiswa-photo">
                            <div class="kkn-image-overlay">
                                <div class="mahasiswa-divisi">Humas & Acara</div>
                                <h3 class="mahasiswa-name">Citra Fikriah Jamal</h3>
                                <div class="mahasiswa-nim">H021231010 &bull; Fisika</div>

                            </div>
                        </div>
                        <div class="mahasiswa-content">
                            <div class="proker-label">Program Kerja Individu</div>
                            <h4 class="proker-title">Sirindu Eco-Science Corner: Media Edukasi Pengelolaan Sampah dan
                                Lingkungan berbasis Sains</h4>
                            <button class="btn-detail-proker" onclick="openProkerModal(this)"
                                data-image="{{ asset('images/kkn/proker/ProkerCitra.jpeg') }}">
                                Lihat Detail
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5l7 7-7 7"></path>
                                </svg>
                            </button>
                            <div class="proker-desc-hidden" style="display: none;">
                                <p>Penerapan alat filtrasi air bersih sederhana berbasis material lokal untuk meningkatkan
                                    kualitas air tanah yang digunakan warga dalam kehidupan sehari-hari.</p>
                            </div>
                            <div class="sosmed-bar">
                                <span class="sosmed-label">Sosial</span>
                                <a href="https://www.instagram.com/ctrafkrh/" target="_blank" class="sosmed-btn ig"
                                    title="Instagram"><svg width="15" height="15" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                    </svg></a>
                                <a href="#" target="_blank" class="sosmed-btn tt" title="TikTok"><svg
                                        width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.2 8.2 0 004.78 1.52V6.75a4.85 4.85 0 01-1.01-.06z" />
                                    </svg></a>
                                <a href="https://www.linkedin.com/in/citra-fikriah-jamal-131672319/" target="_blank"
                                    class="sosmed-btn li" title="LinkedIn"><svg width="15" height="15"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                    </svg></a>
                            </div>
                        </div>
                    </div>

                    <!-- Mahasiswa 5 -->
                    <div class="mahasiswa-card" data-aos="fade-up" data-aos-delay="500">
                        <div class="kkn-image-wrapper">
                            <img src="{{ asset('images/kkn/Ilham.jpg') }}" alt="Foto Anggota" class="mahasiswa-photo">
                            <div class="kkn-image-overlay">
                                <div class="mahasiswa-divisi">PDD</div>
                                <h3 class="mahasiswa-name">Ilham Kurniawan</h3>
                                <div class="mahasiswa-nim">H071231024 &bull; Sistem Informasi</div>

                            </div>
                        </div>
                        <div class="mahasiswa-content">
                            <div class="proker-label">Program Kerja Individu</div>
                            <h4 class="proker-title">Digitalisasi Informasi Kelurahan Sirindu berbasis Website dan
                                Informasi Publik</h4>
                            <button class="btn-detail-proker" onclick="openProkerModal(this)"
                                data-image="{{ asset('images/kkn/proker/ProkerIlham.jpeg') }}">
                                Lihat Detail
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5l7 7-7 7"></path>
                                </svg>
                            </button>
                            <div class="proker-desc-hidden" style="display: none;">
                                <p>Membangun direktori digital untuk memetakan seluruh potensi UMKM dan sumber daya alam di
                                    kelurahan agar dapat diakses luas oleh publik.</p>
                            </div>
                            <div class="sosmed-bar">
                                <span class="sosmed-label">Sosial</span>
                                <a href="https://www.instagram.com/wannn_il/" target="_blank" class="sosmed-btn ig"
                                    title="Instagram"><svg width="15" height="15" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                    </svg></a>
                                <a href="https://github.com/WannnIl" target="_blank" class="sosmed-btn gh"
                                    title="GitHub"><svg width="15" height="15" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                                    </svg></a>
                                <a href="https://www.linkedin.com/in/ilham-kurniawan-a93b30304/" target="_blank"
                                    class="sosmed-btn li" title="LinkedIn"><svg width="15" height="15"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                    </svg></a>
                            </div>
                        </div>
                    </div>

                    <!-- Mahasiswa 7 -->
                    <div class="mahasiswa-card" data-aos="fade-up" data-aos-delay="600">
                        <div class="kkn-image-wrapper">
                            <img src="{{ asset('images/kkn/Nanda.jpg') }}" alt="Foto Anggota" class="mahasiswa-photo">
                            <div class="kkn-image-overlay">
                                <div class="mahasiswa-divisi">Humas & Acara</div>
                                <h3 class="mahasiswa-name">Nanda Nurwalida Putri</h3>
                                <div class="mahasiswa-nim">E071231009 &bull; Antropologi</div>

                            </div>
                        </div>
                        <div class="mahasiswa-content">
                            <div class="proker-label">Program Kerja Individu</div>
                            <h4 class="proker-title">Video Dokumenter Potensi Wisata, Budaya, dan Kehidupan Masyarakat
                                Kelurahan Sirindu</h4>
                            <button class="btn-detail-proker" onclick="openProkerModal(this)"
                                data-image="{{ asset('images/kkn/proker/ProkerNanda.jpeg') }}">
                                Lihat Detail
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5l7 7-7 7"></path>
                                </svg>
                            </button>
                            <div class="proker-desc-hidden" style="display: none;">
                                <p>Melakukan riset partisipatif dan pendampingan terhadap tokoh adat dalam melestarikan
                                    tradisi lisan dan kearifan lokal gotong royong warga.</p>
                            </div>
                            <div class="sosmed-bar">
                                <span class="sosmed-label">Sosial</span>
                                <a href="https://www.instagram.com/nndaputryy_/" target="_blank" class="sosmed-btn ig"
                                    title="Instagram"><svg width="15" height="15" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                    </svg></a>
                                <a href="https://www.tiktok.com/@nawwwppppp" target="_blank" class="sosmed-btn tt"
                                    title="TikTok"><svg width="15" height="15" fill="currentColor"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.2 8.2 0 004.78 1.52V6.75a4.85 4.85 0 01-1.01-.06z" />
                                    </svg></a>
                                <a href="https://www.linkedin.com/in/nanda-nurwalida-putri-34b4a2429/" target="_blank"
                                    class="sosmed-btn li" title="LinkedIn"><svg width="15" height="15"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                    </svg></a>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <!-- Modal Container -->
            <div id="prokerModal" class="modal-overlay">
                <div class="modal-container">
                    <button class="modal-close" onclick="closeProkerModal()">&times;</button>
                    <div class="modal-header">
                        <h3 id="modalTitle">Judul Proker</h3>
                    </div>
                    <div class="modal-body">
                        <div class="modal-image-placeholder">
                            <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 1rem;">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                            <span>Foto Dokumentasi (Opsional)</span>
                        </div>
                        <div id="modalContent" class="modal-content-text">
                            <!-- Isi deskripsi proker akan dimuat secara dinamis oleh Javascript -->
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <script>
            function openProkerModal(btn) {
                const card = btn.closest('.mahasiswa-card');
                const title = card.querySelector('.proker-title').innerText;
                const content = card.querySelector('.proker-desc-hidden').innerHTML;
                const imageSrc = btn.getAttribute('data-image');

                document.getElementById('modalTitle').innerText = title;
                document.getElementById('modalContent').innerHTML = content;

                const imageContainer = document.querySelector('.modal-image-placeholder');
                if (imageSrc && imageSrc.trim() !== '') {
                    imageContainer.innerHTML =
                        `<img src="${imageSrc}" alt="Dokumentasi Proker" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">`;
                    imageContainer.style.border = 'none';
                    imageContainer.style.background = 'transparent';
                } else {
                    imageContainer.innerHTML = `
                        <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 1rem;">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                        <span>Foto Dokumentasi (Opsional)</span>
                    `;
                    imageContainer.style.border = '';
                    imageContainer.style.background = '';
                }

                const modal = document.getElementById('prokerModal');
                modal.style.display = 'flex';
                setTimeout(() => {
                    modal.classList.add('active');
                }, 10);
                document.body.style.overflow = 'hidden';
            }

            function closeProkerModal() {
                const modal = document.getElementById('prokerModal');
                modal.classList.remove('active');
                setTimeout(() => {
                    modal.style.display = 'none';
                }, 300);
                document.body.style.overflow = '';
            }

            // Tutup saat area luar diklik
            document.getElementById('prokerModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeProkerModal();
                }
            });

            // Logika Carousel Proker Utama
            let slideIndex = 0;
            const carouselInner = document.getElementById('prokerCarouselInner');
            const dots = document.querySelectorAll('.carousel-dot');
            const totalSlides = 3;
            let slideInterval;

            function updateCarousel() {
                if (!carouselInner) return;
                carouselInner.style.transform = `translateX(-${slideIndex * 100}%)`;

                dots.forEach((dot, index) => {
                    if (index === slideIndex) {
                        dot.style.opacity = '1';
                        dot.style.width = '25px';
                    } else {
                        dot.style.opacity = '0.5';
                        dot.style.width = '10px';
                    }
                });
            }

            function moveCarousel(step) {
                slideIndex = (slideIndex + step + totalSlides) % totalSlides;
                updateCarousel();
                resetInterval();
            }

            function currentSlide(n) {
                slideIndex = n;
                updateCarousel();
                resetInterval();
            }

            function resetInterval() {
                clearInterval(slideInterval);
                slideInterval = setInterval(() => {
                    moveCarousel(1);
                }, 4000);
            }

            // Mulai auto-slide
            if (carouselInner) {
                resetInterval();
            }
        </script>
    </div>
@endsection
