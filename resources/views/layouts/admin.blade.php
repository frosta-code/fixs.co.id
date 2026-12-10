<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin CMS') - FIXS Construction</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Oswald:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --sidebar-bg: #111417;
            --sidebar-hover: #1c2227;
            --accent: #fcb900;
            --accent-dark: #d99e00;
            --bg: #f4f6f9;
            --card-bg: #ffffff;
            --text-main: #2d3748;
            --text-muted: #718096;
            --border: #e2e8f0;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); color: var(--text-main); display: flex; min-height: 100vh; }
        a { text-decoration: none; color: inherit; }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: #cbd5e1;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }
        .sidebar-brand {
            padding: 24px 20px;
            background-color: #0b0d0e;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-brand img { height: 36px; }
        .sidebar-brand h3 { font-family: 'Oswald', sans-serif; color: #ffffff; font-size: 18px; letter-spacing: 0.5px; }

        .sidebar-menu { list-style: none; padding: 20px 0; flex: 1; overflow-y: auto; }
        .menu-header { font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; padding: 12px 20px 6px; letter-spacing: 1px; }
        .menu-item a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 20px;
            font-size: 14.5px;
            font-weight: 500;
            color: #94a3b8;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }
        .menu-item a:hover, .menu-item.active a {
            background-color: var(--sidebar-hover);
            color: #ffffff;
            border-left-color: var(--accent);
        }
        .menu-item a i { font-size: 16px; width: 20px; text-align: center; color: #64748b; }
        .menu-item a:hover i, .menu-item.active a i { color: var(--accent); }

        /* MAIN CONTENT */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        .top-navbar {
            background-color: #ffffff;
            height: 70px;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }
        .page-content {
            padding: 30px;
            flex: 1;
        }

        /* CARD & UI */
        .card {
            background: #ffffff;
            border-radius: 8px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin-bottom: 25px;
            overflow: hidden;
        }
        .card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #fafbfc;
        }
        .card-title { font-size: 17px; font-weight: 600; color: #1e293b; }
        .card-body { padding: 24px; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-primary { background-color: var(--accent); color: #111; }
        .btn-primary:hover { background-color: var(--accent-dark); }
        .btn-dark { background-color: #1e293b; color: #fff; }
        .btn-dark:hover { background-color: #0f172a; }
        .btn-danger { background-color: #ef4444; color: #fff; }
        .btn-danger:hover { background-color: #dc2626; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }

        .table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        .table th { background: #f8fafc; padding: 12px 16px; font-weight: 600; color: #475569; border-bottom: 1px solid var(--border); }
        .table td { padding: 14px 16px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        .table tr:hover td { background-color: #f8fafc; }

        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13.5px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.2s;
        }
        .form-control:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(252, 185, 0, 0.25); }

        .alert { padding: 14px 20px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-primary { background: #e0f2fe; color: #0369a1; }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('assets/images/FIXs-Landscape-Logo-White-web.png') }}" alt="FIXS Logo">
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Menu Utama</li>
            <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                <a href="{{ route('admin.menu.index') }}"><i class="fas fa-bars-staggered"></i> Menu & Navbar Bersarang</a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                <a href="{{ route('admin.pages.index') }}"><i class="fas fa-file-pen"></i> Editor Konten Halaman</a>
            </li>

            <li class="menu-header">Manajemen Konten</li>
            <li class="menu-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <a href="{{ route('admin.services.index') }}"><i class="fas fa-hard-hat"></i> Layanan Konstruksi</a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                <a href="{{ route('admin.blog.index') }}"><i class="fas fa-newspaper"></i> Artikel Blog</a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                <a href="{{ route('admin.inquiries.index') }}"><i class="fas fa-envelope"></i> Pesan Masuk / Leads</a>
            </li>

            <li class="menu-header">Sistem & Tampilan</li>
            <li class="menu-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <a href="{{ route('admin.settings.index') }}"><i class="fas fa-sliders"></i> Pengaturan Website</a>
            </li>
            <li class="menu-item">
                <a href="/" target="_blank"><i class="fas fa-arrow-up-right-from-square"></i> Lihat Website Live</a>
            </li>
        </ul>
    </aside>

    <!-- Content Area -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div>
                <h2 style="font-size: 20px; font-weight: 700; color: #0f172a;">@yield('page_title', 'Dashboard')</h2>
            </div>
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 700;">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div>
                        <div style="font-size: 14px; font-weight: 600;">{{ auth()->user()->name ?? 'Administrator' }}</div>
                        <div style="font-size: 12px; color: var(--text-muted);">{{ auth()->user()->email ?? 'admin@fixs.co.id' }}</div>
                    </div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-dark btn-sm" title="Keluar">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Page Container -->
        <main class="page-content">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') ?? $errors->first() }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>

