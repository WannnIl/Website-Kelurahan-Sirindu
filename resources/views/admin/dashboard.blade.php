@extends('admin.layouts.app')

@section('content')
@php
    $articleCount  = \App\Models\Article::count();
    $agendaCount   = \App\Models\Agenda::count();
    $officialCount = \App\Models\Official::count();
@endphp

<style>
    /* ── Dashboard specific styles ── */
    .hero-greeting {
        margin-bottom: 2rem;
        animation: fadeUp 0.4s ease backwards;
    }
    .hero-greeting h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 2.5rem;
        font-weight: 900;
        letter-spacing: -1.5px;
        color: var(--ink);
        line-height: 1;
    }
    .hero-greeting h1 em {
        font-style: normal;
        color: var(--blue);
    }
    .hero-greeting p {
        margin-top: 0.5rem;
        font-size: 0.95rem;
        color: var(--muted);
        font-weight: 400;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Stats row ── */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
        margin-bottom: 1.75rem;
    }

    .stat-tile {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 20px;
        padding: 1.75rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        animation: fadeUp 0.4s cubic-bezier(0.16,1,0.3,1) backwards;
        transition: transform 0.25s, box-shadow 0.25s;
        position: relative;
        overflow: hidden;
    }
    .stat-tile::after {
        content: '';
        position: absolute;
        right: -20px;
        bottom: -20px;
        width: 90px;
        height: 90px;
        border-radius: 50%;
        opacity: 0.04;
    }
    .stat-tile:nth-child(1) { animation-delay: 0.05s; }
    .stat-tile:nth-child(2) { animation-delay: 0.1s; }
    .stat-tile:nth-child(3) { animation-delay: 0.15s; }
    .stat-tile:nth-child(1)::after { background: #2563eb; }
    .stat-tile:nth-child(2)::after { background: #10b981; }
    .stat-tile:nth-child(3)::after { background: #f59e0b; }

    .stat-tile:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.5rem;
    }

    .stat-icon.blue   { background: #eff6ff; }
    .stat-icon.green  { background: #ecfdf5; }
    .stat-icon.amber  { background: #fffbeb; }

    .stat-num {
        font-family: 'Outfit', sans-serif;
        font-size: 2.5rem;
        font-weight: 900;
        color: var(--ink);
        line-height: 1;
        letter-spacing: -1px;
    }
    .stat-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--muted);
        margin-top: 0.25rem;
    }

    /* ── Menu grid ── */
    .menu-section-label {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--muted);
        margin-bottom: 1rem;
        margin-top: 0.25rem;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1rem;
    }

    .menu-tile {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        background: var(--white);
        border: 1.5px solid var(--line);
        border-radius: 16px;
        text-decoration: none;
        color: var(--ink-2);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        animation: fadeUp 0.4s cubic-bezier(0.16,1,0.3,1) backwards;
    }
    .menu-tile:nth-child(1) { animation-delay: 0.2s; }
    .menu-tile:nth-child(2) { animation-delay: 0.25s; }
    .menu-tile:nth-child(3) { animation-delay: 0.3s; }
    .menu-tile:nth-child(4) { animation-delay: 0.35s; }
    .menu-tile:nth-child(5) { animation-delay: 0.4s; }
    .menu-tile:nth-child(6) { animation-delay: 0.45s; }

    .menu-tile:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.07);
        border-color: var(--blue);
    }

    .menu-tile-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
        background: var(--ghost);
        transition: transform 0.25s ease;
    }

    .menu-tile:hover .menu-tile-icon {
        transform: scale(1.1);
    }

    .menu-tile-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--ink);
    }
    .menu-tile-desc {
        font-size: 0.8rem;
        color: var(--muted);
        margin-top: 0.15rem;
        font-weight: 400;
    }
    .menu-tile-arrow {
        margin-left: auto;
        color: var(--line);
        transition: all 0.25s;
        flex-shrink: 0;
    }
    .menu-tile:hover .menu-tile-arrow {
        color: var(--blue);
        transform: translateX(3px);
    }
</style>

<!-- Greeting -->
<div class="hero-greeting">
    <h1>Selamat datang, <em>{{ explode(' ', Auth::user()->name)[0] }}.</em></h1>
    <p>Panel administrasi Kelurahan Sirindu — hari ini {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
</div>

<!-- Stats -->
<div class="stats-row">
    <div class="stat-tile">
        <div class="stat-icon blue">📰</div>
        <div>
            <div class="stat-num">{{ $articleCount }}</div>
            <div class="stat-label">Total Berita</div>
        </div>
    </div>
    <div class="stat-tile">
        <div class="stat-icon green">📅</div>
        <div>
            <div class="stat-num">{{ $agendaCount }}</div>
            <div class="stat-label">Agenda Kegiatan</div>
        </div>
    </div>
    <div class="stat-tile">
        <div class="stat-icon amber">👥</div>
        <div>
            <div class="stat-num">{{ $officialCount }}</div>
            <div class="stat-label">Perangkat Kelurahan</div>
        </div>
    </div>
</div>

<!-- Quick Access -->
<div class="menu-section-label">Akses Cepat</div>
<div class="menu-grid">
    @php
    $menus = [
        ['route' => 'admin.profiles.index',  'icon' => '📋', 'label' => 'Profil Kelurahan', 'desc' => 'Sejarah, Visi & Misi'],
        ['route' => 'admin.officials.index',  'icon' => '👤', 'label' => 'Perangkat Kelurahan', 'desc' => 'Struktur Organisasi'],
        ['route' => 'admin.lingkungan.index', 'icon' => '🏡', 'label' => 'Data Lingkungan', 'desc' => '5 Wilayah Kelurahan'],
        ['route' => 'admin.potentials.index', 'icon' => '⭐', 'label' => 'Potensi & UMKM', 'desc' => 'Potensi Kelurahan'],
        ['route' => 'admin.articles.index',   'icon' => '📰', 'label' => 'Berita & Kegiatan', 'desc' => 'Publikasi Berita'],
        ['route' => 'admin.agendas.index',    'icon' => '📅', 'label' => 'Agenda Kegiatan', 'desc' => 'Jadwal Acara'],
    ];
    @endphp

    @foreach($menus as $menu)
    <a href="{{ route($menu['route']) }}" class="menu-tile">
        <div class="menu-tile-icon">{{ $menu['icon'] }}</div>
        <div>
            <div class="menu-tile-title">{{ $menu['label'] }}</div>
            <div class="menu-tile-desc">{{ $menu['desc'] }}</div>
        </div>
        <div class="menu-tile-arrow">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
        </div>
    </a>
    @endforeach
</div>

@endsection
