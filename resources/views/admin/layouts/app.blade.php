<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Kelurahan Sirindu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue:       #2563eb;
            --blue-soft:  #eff6ff;
            --blue-glow:  rgba(37, 99, 235, 0.18);
            --danger:     #ef4444;
            --warning:    #f59e0b;
            --success:    #10b981;
            --ink:        #0d1117;
            --ink-2:      #1e293b;
            --muted:      #64748b;
            --ghost:      #f1f5f9;
            --line:       #e2e8f0;
            --white:      #ffffff;

            /* Sidebar palette */
            --sb-bg:      #111827;
            --sb-border:  rgba(255,255,255,0.06);
            --sb-text:    #94a3b8;
            --sb-hover:   rgba(255,255,255,0.05);
            --sb-active-text: #ffffff;
            --sb-width:   240px;
        }

        html, body { height: 100%; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: var(--ink-2);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* ═══════════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════════ */
        .sidebar {
            width: var(--sb-width);
            min-width: var(--sb-width);
            background: var(--sb-bg);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            flex-shrink: 0;
            position: relative;
        }

        /* Subtle noise/grain texture via pseudo-element */
        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* ── Brand ── */
        .sb-brand {
            padding: 1.5rem 1.25rem 1.25rem;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            z-index: 1;
            border-bottom: 1px solid var(--sb-border);
        }

        .sb-brand-mark {
            width: 34px;
            height: 34px;
            background: var(--blue);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(37,99,235,0.4);
        }

        .sb-brand-text {
            line-height: 1.2;
        }
        .sb-brand-name {
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 800;
            color: #f1f5f9;
            letter-spacing: -0.3px;
        }
        .sb-brand-sub {
            font-size: 0.68rem;
            color: #475569;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 1px;
        }

        /* ── Nav scroll ── */
        .sb-nav {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0;
            position: relative;
            z-index: 1;
        }
        .sb-nav::-webkit-scrollbar { display: none; }

        /* ── Section label ── */
        .sb-section {
            padding: 1.25rem 1.5rem 0.5rem;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #334155;
        }

        /* ── Nav link ── */
        .sb-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 1rem;
            margin: 0 0.75rem 0.1rem;
            border-radius: 10px;
            color: var(--sb-text);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            position: relative;
        }

        .sb-link:hover {
            background: var(--sb-hover);
            color: #cbd5e1;
        }

        /* Active state — pill with left accent line */
        .sb-link.active {
            background: rgba(37, 99, 235, 0.12);
            color: #93c5fd;
            font-weight: 600;
        }

        .sb-link.active::before {
            content: '';
            position: absolute;
            left: -0.75rem;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: var(--blue);
            border-radius: 0 3px 3px 0;
        }

        .sb-icon {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
        .sb-link:hover .sb-icon,
        .sb-link.active .sb-icon { opacity: 1; }

        .sb-link-label { flex: 1; }

        /* ── Divider ── */
        .sb-divider {
            height: 1px;
            background: var(--sb-border);
            margin: 0.75rem 1.25rem;
        }

        /* ── Footer ── */
        .sb-footer {
            position: relative;
            z-index: 1;
            border-top: 1px solid var(--sb-border);
            padding: 1rem 0.75rem;
        }

        .sb-logout {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            padding: 0.6rem 1rem;
            border-radius: 10px;
            background: none;
            border: none;
            color: #f87171;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
            text-align: left;
        }
        .sb-logout:hover {
            background: rgba(239,68,68,0.08);
            color: #fca5a5;
        }

        /* ═══════════════════════════════════════
           MAIN SHELL
        ═══════════════════════════════════════ */
        .shell {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-width: 0;
        }

        /* Top bar */
        .topbar {
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            background: var(--white);
            border-bottom: 1px solid var(--line);
            flex-shrink: 0;
        }

        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.82rem;
            color: var(--muted);
            font-weight: 500;
        }
        .topbar-breadcrumb b { color: var(--ink-2); font-weight: 700; }

        .topbar-right { display: flex; align-items: center; gap: 0.75rem; }

        .topbar-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--muted);
            text-decoration: none;
            padding: 0.4rem 0.9rem;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--white);
            transition: all 0.2s;
        }
        .topbar-btn:hover {
            border-color: var(--blue);
            color: var(--blue);
            background: var(--blue-soft);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ink-2);
            padding: 0.35rem 0.8rem 0.35rem 0.35rem;
            border: 1px solid var(--line);
            border-radius: 30px;
            transition: all 0.2s;
            background: var(--white);
        }
        .topbar-user:hover {
            border-color: var(--blue);
            background: var(--blue-soft);
            color: var(--blue);
        }
        .topbar-avatar {
            width: 30px;
            height: 30px;
            background: var(--blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 0.72rem;
            font-weight: 800;
            font-family: 'Outfit', sans-serif;
        }

        /* ═══════════════════════════════════════
           CONTENT AREA
        ═══════════════════════════════════════ */
        .content-area {
            flex: 1;
            overflow-y: auto;
            padding: 2rem 2.5rem;
        }
        .content-area::-webkit-scrollbar { width: 4px; }
        .content-area::-webkit-scrollbar-thumb { background: var(--line); border-radius: 10px; }

        /* ═══════════════════════════════════════
           PAGE HEADER
        ═══════════════════════════════════════ */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            animation: fadeUp 0.4s ease backwards;
        }
        .page-header h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            letter-spacing: -1px;
            color: var(--ink);
            line-height: 1;
        }
        .page-header-sub {
            font-size: 0.85rem;
            color: var(--muted);
            margin-top: 0.3rem;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ═══════════════════════════════════════
           BUTTONS
        ═══════════════════════════════════════ */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.6rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            white-space: nowrap;
        }
        .btn-primary, .btn:not([class*="btn-"]) {
            background: var(--blue);
            color: #fff;
            box-shadow: 0 2px 8px rgba(37,99,235,0.25);
        }
        .btn-primary:hover, .btn:not([class*="btn-"]):hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37,99,235,0.3);
        }
        .btn-danger {
            background: var(--danger);
            color: #fff;
        }
        .btn-danger:hover {
            background: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(239,68,68,0.3);
        }
        .btn-warning {
            background: var(--warning);
            color: #fff;
        }
        .btn-warning:hover {
            background: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(245,158,11,0.3);
        }
        .btn-secondary {
            background: var(--white);
            color: var(--ink-2);
            border: 1.5px solid var(--line);
        }
        .btn-secondary:hover {
            border-color: var(--blue);
            color: var(--blue);
            background: var(--blue-soft);
        }

        /* ═══════════════════════════════════════
           CARD
        ═══════════════════════════════════════ */
        .card {
            background: var(--white);
            border-radius: 16px;
            padding: 1.75rem;
            border: 1px solid var(--line);
            margin-bottom: 1.5rem;
            animation: fadeUp 0.35s cubic-bezier(0.16,1,0.3,1) backwards;
        }
        .card:nth-child(2) { animation-delay: 0.05s; }
        .card:nth-child(3) { animation-delay: 0.1s; }

        /* ═══════════════════════════════════════
           TABLE
        ═══════════════════════════════════════ */
        .table-wrapper {
            background: var(--white);
            border-radius: 14px;
            border: 1px solid var(--line);
            overflow: hidden;
            animation: fadeUp 0.35s cubic-bezier(0.16,1,0.3,1) backwards;
        }
        table { width: 100%; border-collapse: collapse; }
        table th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--line);
        }
        table td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
            font-weight: 500;
            vertical-align: middle;
            color: var(--ink-2);
        }
        table tbody tr:last-child td { border-bottom: none; }
        table tbody tr { transition: background 0.15s; }
        table tbody tr:hover { background: #fafbff; }

        /* ═══════════════════════════════════════
           FORM
        ═══════════════════════════════════════ */
        .form-group { margin-bottom: 1.5rem; }
        .form-group label {
            display: block;
            margin-bottom: 0.45rem;
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--ink-2);
        }
        .form-control {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            color: var(--ink-2);
            background: var(--white);
            transition: all 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px var(--blue-glow);
        }
        textarea.form-control { resize: vertical; min-height: 120px; }

        /* ═══════════════════════════════════════
           ALERTS & MISC
        ═══════════════════════════════════════ */
        .alert {
            padding: 0.9rem 1.25rem;
            border-radius: 10px;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger  { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        .action-group { display: flex; gap: 0.4rem; align-items: center; }

        .card-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--line);
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('styles')
</head>
<body>

    <!-- ═══ SIDEBAR ═══ -->
    <aside class="sidebar">
        <!-- Brand -->
        <div class="sb-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Kelurahan" style="width: 34px; height: auto; object-fit: contain;">
            <div class="sb-brand-text">
                <div class="sb-brand-name">Kelurahan Sirindu</div>
                <div class="sb-brand-sub">Admin Panel</div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="sb-nav">
            <div class="sb-section">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}"
               class="sb-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="sb-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                <span class="sb-link-label">Dashboard</span>
            </a>

            <div class="sb-divider"></div>
            <div class="sb-section">Kelola Konten</div>
        
            <a href="{{ route('admin.sliders.index') }}"
               class="sb-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                <svg class="sb-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="18" height="14" rx="2"/>
                    <path d="M3 13l4-4 4 4 M14 9l2-2 5 5 M8 21h8 M12 17v4"/>
                </svg>
                <span class="sb-link-label">Slide Beranda</span>
            </a>

            <a href="{{ route('admin.profiles.index') }}"
               class="sb-link {{ request()->routeIs('admin.profiles.*') ? 'active' : '' }}">
                <svg class="sb-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 21v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                <span class="sb-link-label">Profil Kelurahan</span>
            </a>

            <a href="{{ route('admin.officials.index') }}"
               class="sb-link {{ request()->routeIs('admin.officials.*') ? 'active' : '' }}">
                <svg class="sb-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
                <span class="sb-link-label">Perangkat Kelurahan</span>
            </a>

            <a href="{{ route('admin.lingkungan.index') }}"
               class="sb-link {{ request()->routeIs('admin.lingkungan.*') ? 'active' : '' }}">
                <svg class="sb-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <span class="sb-link-label">Data Lingkungan</span>
            </a>

            <a href="{{ route('admin.demographics.index') }}"
               class="sb-link {{ request()->routeIs('admin.demographics.*') ? 'active' : '' }}">
                <svg class="sb-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
                <span class="sb-link-label">Data Demografi</span>
            </a>

            <a href="{{ route('admin.potentials.index') }}"
               class="sb-link {{ request()->routeIs('admin.potentials.*') ? 'active' : '' }}">
                <svg class="sb-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
                <span class="sb-link-label">Potensi & UMKM</span>
            </a>

            <div class="sb-divider"></div>
            <div class="sb-section">Publikasi</div>

            <a href="{{ route('admin.articles.index') }}"
               class="sb-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <svg class="sb-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
                <span class="sb-link-label">Berita & Kegiatan</span>
            </a>

            <a href="{{ route('admin.agendas.index') }}"
               class="sb-link {{ request()->routeIs('admin.agendas.*') ? 'active' : '' }}">
                <svg class="sb-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span class="sb-link-label">Agenda Kegiatan</span>
            </a>
        </nav>

        <!-- Footer -->
        <div class="sb-footer">
            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sb-logout">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══ MAIN ═══ -->
    <div class="shell">
        <!-- Top bar -->
        <div class="topbar">
            <div class="topbar-breadcrumb">
                Admin
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
                <b>{{ ucfirst(request()->segment(2) ?? 'Dashboard') }}</b>
            </div>
            <div class="topbar-right">
                <a href="{{ route('home') }}" target="_blank" class="topbar-btn">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/>
                        <polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                    Lihat Website
                </a>
                <a href="{{ route('admin.account.edit') }}" style="text-decoration: none;">
                    <div class="topbar-user">
                        @if(Auth::user()->photo)
                            <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Profile" class="topbar-avatar" style="object-fit: cover;">
                        @else
                            <div class="topbar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        @endif
                        {{ Auth::user()->name }}
                    </div>
                </a>
            </div>
        </div>

        <!-- Content -->
        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <script>
        // Global SweetAlert for Session Success
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000,
                customClass: {
                    popup: 'swal2-custom-popup'
                }
            });
        @endif

        // Global SweetAlert for Session Error
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                showConfirmButton: true,
                confirmButtonColor: '#2563eb'
            });
        @endif

        // Global Delete Confirmation
        document.addEventListener('DOMContentLoaded', function () {
            const deleteForms = document.querySelectorAll('.form-delete');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault(); // Mencegah form langsung dikirim

                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit(); // Submit form jika user memilih "Ya, Hapus!"
                        }
                    });
                });
            });

            // Logout Confirmation
            const logoutForm = document.getElementById('logout-form');
            if (logoutForm) {
                logoutForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Konfirmasi Keluar',
                        text: "Apakah Anda yakin ingin keluar dari halaman admin?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Keluar!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            logoutForm.submit();
                        }
                    });
                });
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
