@extends('layouts.main')

@section('title', 'Kelurahan Sirindu - Beranda')
@section('navbar_class', 'navbar-transparent')

@section('content')
<style>
    /* Slider Styles */
    .slider-container {
        position: relative;
        width: 100%;
        height: 100vh; /* Fill full screen */
        overflow: hidden;
        margin-top: -80px; /* Offset to go under navbar since navbar is fixed */
    }
    .slide {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        opacity: 0;
        transition: opacity 1s ease-in-out;
        background-size: cover;
        background-position: center;
    }
    .slide.active {
        opacity: 1;
    }
    .slide-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.4);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        text-align: center;
        padding: 2rem;
    }
    .slide-title {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #ffffff !important;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.6);
    }
    .slide-subtitle {
        font-size: 1.5rem;
        color: #ffffff !important;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.6);
        margin-bottom: 2rem;
        max-width: 800px;
    }
    
    .hero-buttons {
        display: flex;
        gap: 1.25rem;
        margin-top: 1rem;
        animation: heroFadeUp 1s cubic-bezier(0.16, 1, 0.3, 1) 0.5s backwards;
    }

    .btn-hero-solid {
        background: #ffffff;
        color: #0f172a;
        padding: 0.9rem 2.25rem;
        border-radius: 99px;
        font-weight: 800;
        font-size: 1.05rem;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        letter-spacing: -0.2px;
    }

    .btn-hero-solid:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 35px -5px rgba(255,255,255,0.3);
        background: #f8fafc;
        color: var(--primary-dark);
    }

    .btn-hero-glass {
        background: rgba(15, 23, 42, 0.35);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        color: #ffffff;
        padding: 0.9rem 2.25rem;
        border-radius: 99px;
        font-weight: 700;
        font-size: 1.05rem;
        text-decoration: none;
        border: 1px solid rgba(255, 255, 255, 0.4);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        letter-spacing: -0.2px;
    }

    .btn-hero-glass svg {
        transition: transform 0.3s ease;
    }

    .btn-hero-glass:hover {
        transform: translateY(-4px);
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.8);
        box-shadow: 0 20px 35px -5px rgba(0,0,0,0.2);
    }

    .btn-hero-glass:hover svg {
        transform: translateX(4px);
    }

    @keyframes heroFadeUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @media (max-width: 640px) {
        .slide-title {
            font-size: 2.2rem;
            line-height: 1.2;
            margin-bottom: 0.5rem;
        }
        .slide-subtitle {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }
        .hero-buttons {
            flex-direction: column;
            width: 100%;
            padding: 0 1rem;
            gap: 1rem;
        }
        .btn-hero-solid, .btn-hero-glass {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="slider-container">
    <div class="slide active" style="background-image: url('{{ asset('images/home/slide1.png') }}');">
        <div class="slide-overlay">
            <h1 class="slide-title">Selamat Datang di<br>Website Resmi Kelurahan Sirindu</h1>
            <p class="slide-subtitle">Lingkungan Asri, Warga Berseri</p>
            <div class="hero-buttons">
                <a href="{{ route('profil') }}" class="btn-hero-solid">Profil Kelurahan</a>
                <a href="#jelajahi" class="btn-hero-glass">Jelajahi <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path></svg></a>
            </div>
        </div>
    </div>
    <div class="slide" style="background-image: url('{{ asset('images/home/slide2.jpg') }}');">
        <div class="slide-overlay">
            <h1 class="slide-title">Membangun Bersama</h1>
            <p class="slide-subtitle">Gotong royong untuk kemajuan desa</p>
            <div class="hero-buttons">
                <a href="{{ route('profil') }}" class="btn-hero-solid">Profil Kelurahan</a>
                <a href="#jelajahi" class="btn-hero-glass">Jelajahi <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path></svg></a>
            </div>
        </div>
    </div>
    <div class="slide" style="background-image: url('{{ asset('images/home/slide3.jpg') }}');">
        <div class="slide-overlay">
            <h1 class="slide-title">Pelayanan Prima</h1>
            <p class="slide-subtitle">Berdedikasi melayani seluruh warga</p>
            <div class="hero-buttons">
                <a href="{{ route('profil') }}" class="btn-hero-solid">Profil Kelurahan</a>
                <a href="#jelajahi" class="btn-hero-glass">Jelajahi <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path></svg></a>
            </div>
        </div>
    </div>
</div>

<section id="jelajahi" class="statistik-premium" style="padding: 7rem 0; background: #ffffff; position: relative; overflow: hidden; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
    <!-- Minimalist dotted background -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 32px 32px; opacity: 0.5;"></div>
    
    <div class="container" style="position: relative; z-index: 1;">
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 4rem;">
            
            <!-- Left Side: Typography & Context -->
            <div class="typo-context" style="flex: 1; min-width: 300px;" data-aos="fade-right">
                <div style="display: inline-block; padding: 0.5rem 1rem; background: rgba(37, 99, 235, 0.1); color: var(--primary-dark); font-weight: 700; font-size: 0.85rem; letter-spacing: 1.5px; border-radius: 99px; margin-bottom: 1.5rem; text-transform: uppercase;">
                    Fakta & Angka
                </div>
                <h2 style="font-size: 3.2rem; font-weight: 800; color: #0f172a; line-height: 1.1; margin-bottom: 1.5rem; letter-spacing: -1px;">
                    Tumbuh Bersama<br>
                    <span style="color: var(--primary);">Data & Fakta</span>
                </h2>
                <p style="font-size: 1.1rem; color: #64748b; line-height: 1.8; margin-bottom: 2.5rem; max-width: 450px;">
                    Kami percaya bahwa transparansi data adalah fondasi utama untuk membangun Kelurahan Sirindu yang lebih maju, inklusif, dan sejahtera bagi seluruh warga.
                </p>
                <div style="width: 60px; height: 4px; background: var(--primary); border-radius: 2px;"></div>
            </div>
            
            <!-- Right Side: Bento Grid Stats -->
            <div class="stat-bento-grid" style="flex: 1.2; min-width: 300px; display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; align-items: stretch;">
                
                <!-- Stat Card 1: Total Penduduk (Large) -->
                <div style="background: white; border: 1px solid #e2e8f0; padding: 2.5rem; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); transition: all 0.3s ease; display: flex; flex-direction: column; justify-content: center;" data-aos="fade-up" data-aos-delay="100" class="stat-premium-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem;">
                        <span style="font-size: 0.9rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 1px;">Total Penduduk</span>
                        <svg width="24" height="24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                    <div class="stat-number" style="font-size: 4rem; font-weight: 800; color: #0f172a; line-height: 1; letter-spacing: -2px; margin-bottom: 0.5rem;" data-target="{{ $demographic->total_population }}">0</div>
                    <div style="font-size: 0.9rem; color: #94a3b8; font-weight: 500;">Tersebar di 5 Lingkungan</div>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <!-- Stat Card 2: Lingkungan (Small Top) -->
                    <div style="background: white; border: 1px solid #e2e8f0; padding: 2rem; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); transition: all 0.3s ease; flex: 1; display: flex; flex-direction: column; justify-content: center;" data-aos="fade-up" data-aos-delay="200" class="stat-premium-card">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                            <span style="font-size: 0.85rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 1px;">Lingkungan</span>
                            <svg width="20" height="20" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        </div>
                        <div class="stat-number" style="font-size: 2.8rem; font-weight: 800; color: #0f172a; line-height: 1; letter-spacing: -1px;" data-target="5">0</div>
                    </div>
                    
                    <div class="stat-sub-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <!-- Stat 3: Laki-laki -->
                        <div style="background: white; border: 1px solid #e2e8f0; padding: 1.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); transition: all 0.3s ease;" data-aos="fade-up" data-aos-delay="300" class="stat-premium-card">
                            <span style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Laki-laki</span>
                            <div class="stat-number" style="font-size: 1.8rem; font-weight: 800; color: var(--primary); line-height: 1; letter-spacing: -1px;" data-target="{{ $demographic->male_population }}">0</div>
                        </div>
                        
                        <!-- Stat 4: Perempuan -->
                        <div style="background: white; border: 1px solid #e2e8f0; padding: 1.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); transition: all 0.3s ease;" data-aos="fade-up" data-aos-delay="400" class="stat-premium-card">
                            <span style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Perempuan</span>
                            <div class="stat-number" style="font-size: 1.8rem; font-weight: 800; color: #e11d48; line-height: 1; letter-spacing: -1px;" data-target="{{ $demographic->female_population }}">0</div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>

<style>
    .stat-premium-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.06) !important;
        border-color: #cbd5e1 !important;
    }
    
    @media (max-width: 768px) {
        .statistik-premium .container > div {
            flex-direction: column;
            gap: 2rem;
        }
        .statistik-premium h2 {
            font-size: 2.5rem !important;
        }
        .berita-agenda-grid {
            grid-template-columns: 1fr !important;
        }
        .glass-card-berita {
            flex-direction: column !important;
        }
        .glass-card-berita img, .glass-card-berita .placeholder-img {
            width: 100% !important;
            height: 200px !important;
        }
        .typo-context, .stat-bento-grid {
            min-width: 100% !important;
        }
        .stat-bento-grid, .stat-sub-grid {
            grid-template-columns: 1fr !important;
        }
        .hero-buttons {
            flex-direction: column;
            width: 100%;
        }
</style>

<!-- Animated Counter Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('.stat-number');
    let observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                const target = +entry.target.getAttribute('data-target');
                const duration = 2000;
                const increment = target / (duration / 16); 
                
                let current = 0;
                const updateCounter = () => {
                    current += increment;
                    if(current < target) {
                        entry.target.innerText = Math.ceil(current).toLocaleString('id-ID');
                        requestAnimationFrame(updateCounter);
                    } else {
                        entry.target.innerText = target.toLocaleString('id-ID');
                    }
                };
                updateCounter();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => observer.observe(counter));
});
</script>

<section style="padding: 4rem 0; overflow: hidden;">
    <div class="container">
        <div class="berita-agenda-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            
            <!-- Berita Terkini -->
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--primary); padding-bottom: 0.5rem; margin-bottom: 2rem;" data-aos="fade-right">
                    <h2 style="color: var(--primary-dark); font-size: 1.8rem;">Berita Terkini</h2>
                    <a href="{{ route('berita') }}" class="btn btn-primary" style="font-size: 0.9rem; padding: 0.5rem 1rem;">Lihat Semua &rarr;</a>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @forelse($articles as $index => $article)
                        <div class="glass-card glass-card-berita" style="display: flex; gap: 1.5rem; padding: 1.5rem; align-items: flex-start;" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" style="width: 200px; height: 130px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            @else
                                <div class="placeholder-img" style="width: 200px; height: 130px; background: rgba(0,0,0,0.03); border-radius: 12px; display:flex; align-items:center; justify-content:center; color: var(--text-light); border: 1px solid var(--border);">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                </div>
                            @endif
                            <div style="flex: 1;">
                                <div style="font-size: 0.9rem; color: var(--text-light); margin-bottom: 0.5rem; font-weight: 600; display: flex; align-items: center; gap: 0.25rem;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    {{ \Carbon\Carbon::parse($article->published_at)->format('d F Y') }}
                                </div>
                                <h3 style="font-size: 1.4rem; margin-bottom: 0.5rem; line-height: 1.3;"><a href="{{ route('berita.show', $article->slug) }}" style="color: var(--primary-dark); text-decoration: none;">{{ $article->title }}</a></h3>
                                <p style="font-size: 1rem; color: var(--text-main); line-height: 1.5; margin-bottom: 1rem; opacity: 0.8;">{{ Str::limit(strip_tags($article->content), 120) }}</p>
                                <a href="{{ route('berita.show', $article->slug) }}" style="color: var(--primary-dark); text-decoration: none; font-weight: 700; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">Baca selengkapnya &rarr;</a>
                            </div>
                        </div>
                    @empty
                        <p style="text-align: center; color: var(--text-main); padding: 2rem;" class="glass-card">Belum ada berita terbaru.</p>
                    @endforelse
                </div>
            </div>

            <!-- Agenda Kegiatan -->
            <div data-aos="fade-left" data-aos-delay="200">
                <div style="border-bottom: 2px solid var(--primary); padding-bottom: 0.5rem; margin-bottom: 2rem;">
                    <h2 style="color: var(--primary-dark); font-size: 1.8rem;">Agenda Kegiatan</h2>
                </div>
                
                <div class="glass-card" style="display: flex; flex-direction: column; gap: 1.5rem; padding: 2rem;">
                    @forelse($agendas as $agenda)
                        <div style="border-left: 4px solid var(--primary); padding-left: 1rem;">
                            <div style="font-weight: 700; color: var(--primary-dark); margin-bottom: 0.25rem; font-size: 0.95rem;">
                                {{ \Carbon\Carbon::parse($agenda->date)->format('d F Y') }}
                            </div>
                            <h4 style="color: var(--text-main); margin-bottom: 0.5rem; font-size: 1.1rem; line-height: 1.3;">{{ $agenda->title }}</h4>
                            <div style="font-size: 0.9rem; color: var(--text-light); display: flex; flex-direction: column; gap: 0.25rem;">
                                <span style="display: flex; align-items: center; gap: 0.35rem;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    {{ $agenda->location }}
                                </span>
                                @if($agenda->time) 
                                <span style="display: flex; align-items: center; gap: 0.35rem;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    {{ \Carbon\Carbon::parse($agenda->time)->format('H:i') }} WIB
                                </span> 
                                @endif
                            </div>
                        </div>
                    @empty
                        <p style="text-align: center; color: var(--text-main); opacity: 0.8;">Tidak ada agenda dalam waktu dekat.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.slide');
        let currentSlide = 0;
        
        if (slides.length > 0) {
            setInterval(() => {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }, 5000); // Ganti gambar setiap 5 detik
        }
    });
</script>
@endsection
