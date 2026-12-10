@php
    $crewUser = auth('crew')->user();
    $companyName = \App\Models\Crew\CrewAppSetting::getValue('company_name', 'PT Frosta Inti Kreasi');
    $logoLight = \App\Models\Crew\CrewAppSetting::getValue('company_logo_light');
    $logoDark = \App\Models\Crew\CrewAppSetting::getValue('company_logo_dark') ?: $logoLight;
    $companyIcon = \App\Models\Crew\CrewAppSetting::getValue('company_icon');
    $iconLight = file_exists(storage_path('app/public/crew_branding/fixs-icon-light.png'))
        ? asset('storage/crew_branding/fixs-icon-light.png')
        : ($companyIcon ? asset('storage/' . $companyIcon) : route('crew.icon'));
    $iconDark = file_exists(storage_path('app/public/crew_branding/fixs-icon-dark.png'))
        ? asset('storage/crew_branding/fixs-icon-dark.png')
        : ($companyIcon ? asset('storage/' . $companyIcon) : route('crew.icon'));

    $openAnomaliesCount = ($crewUser && $crewUser->isHrOrAbove())
        ? \App\Models\Crew\Attendance::where('verification_status', 'needs_review')->count()
        : 0;
    $pendingL1Count = ($crewUser && $crewUser->role === 'supervisor' && $crewUser->active_site_id)
        ? \App\Models\Crew\AttendanceRequest::where('site_id', $crewUser->active_site_id)->where('status_level1', 'pending')->count()
        : 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    <script>
        (function(){try{var s=localStorage.getItem('crew-color-scheme');if(s==='light'||s==='dark'){document.querySelector('meta[name="color-scheme"]').content=s;}if(localStorage.getItem('crew-sidebar-hidden')==='1'){document.documentElement.classList.add('crew-sidebar-hidden');}}catch(e){}})();
    </script>
    <meta name="theme-color" content="#18181B">
    <link rel="manifest" href="{{ route('crew.manifest') }}">
    <link rel="icon" href="{{ $iconDark }}">
    <title>@yield('title', 'FIXS Crew-Site') — {{ $companyName }}</title>
    @vite(['resources/css/crew.css'])
    <script src="{{ asset('js/crew-app.js') }}?v={{ filemtime(public_path('js/crew-app.js')) }}" defer></script>
    @stack('head')
</head>
<body class="crew-body min-h-screen">
    @if($crewUser)
    <div class="crew-shell">
        {{-- Mobile Backdrop --}}
        <div class="crew-sidebar-backdrop no-print" onclick="window.CrewSidebar && window.CrewSidebar.closeMobile()"></div>

        {{-- Single Unified Hide / Unhide Floating Toggle Button --}}
        <button id="crew-sidebar-toggle" type="button" onclick="window.CrewSidebar && window.CrewSidebar.toggle()"
            class="crew-sidebar-toggle no-print" title="Toggle Sidebar (Ctrl+B)" aria-label="Toggle Sidebar" aria-controls="crew-sidebar" aria-expanded="true">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <rect x="3" y="4" width="18" height="16" rx="2"/>
                <path stroke-linecap="round" d="M9 4v16"/>
                <path class="toggle-chevron" style="transform-origin: 14.5px 12px;" stroke-linecap="round" stroke-linejoin="round" d="M13.5 9.5L16 12l-2.5 2.5"/>
            </svg>
        </button>

        {{-- Floating Collapsible Sidebar --}}
        <aside id="crew-sidebar" class="crew-floating-sidebar no-print" aria-label="Navigasi Utama">
            {{-- Sidebar Header with Official fixs.co.id Icon (right padding reserves space for single toggle button) --}}
            <div class="pl-3.5 pr-12 h-14 flex items-center gap-2.5 border-b crew-border shrink-0">
                <a href="{{ $crewUser->role === 'director' ? route('crew.director.index') : route('crew.home') }}" class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ $iconLight }}" alt="FIXS" class="w-7 h-7 rounded-md object-contain shrink-0 crew-only-light border crew-border">
                    <img src="{{ $iconDark }}" alt="FIXS" class="w-7 h-7 rounded-md object-contain shrink-0 crew-only-dark">
                    <div class="min-w-0 leading-tight">
                        <div class="text-xs font-bold tracking-tight truncate">FIXS Crew</div>
                        <div class="text-[10px] crew-muted truncate">Frosta Inti Kreasi</div>
                    </div>
                </a>
            </div>

            {{-- Grouped Navigation --}}
            <nav class="flex-1 overflow-y-auto px-2.5 py-3 space-y-3">
                {{-- GROUP 1: LAPANGAN (Pekerja & Semua Staf Operasional) --}}
                @if($crewUser->role !== 'director')
                <div>
                    <div class="crew-nav-group-label">Lapangan</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('crew.home') }}" class="crew-nav-item {{ request()->routeIs('crew.home') ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Absen</span>
                        </a>
                        <a href="{{ route('crew.history') }}" class="crew-nav-item {{ request()->routeIs('crew.history') ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Riwayat</span>
                        </a>
                        <a href="{{ route('crew.requests.index') }}" class="crew-nav-item {{ request()->routeIs('crew.requests.*') && request('status') !== 'pending' ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Pengajuan</span>
                        </a>
                    </div>
                </div>
                @endif

                {{-- GROUP 2: TOOLS MANDOR --}}
                @if($crewUser->canUseKiosk())
                <div>
                    <div class="crew-nav-group-label">Mandor</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('crew.kiosk.index') }}" class="crew-nav-item {{ request()->routeIs('crew.kiosk.*') ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Mode Kiosk &amp; Cuaca</span>
                        </a>
                        @if($crewUser->role === 'supervisor')
                        <a href="{{ route('crew.requests.index', ['status' => 'pending']) }}" class="crew-nav-item {{ request()->routeIs('crew.requests.*') && request('status') === 'pending' ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="flex-1">Approval L1</span>
                            @if($pendingL1Count > 0)<span class="dot dot-warn" title="{{ $pendingL1Count }} menunggu"></span>@endif
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- GROUP 3: HR OPERASIONAL --}}
                @if($crewUser->isHrOrAbove())
                <div>
                    <div class="crew-nav-group-label">HR Operasional</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('crew.anomalies.index') }}" class="crew-nav-item {{ request()->routeIs('crew.anomalies.*') ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                            <span class="flex-1">Radar Anomali</span>
                            @if($openAnomaliesCount > 0)<span class="dot dot-warn" title="{{ $openAnomaliesCount }} perlu review"></span>@endif
                        </a>
                        <a href="{{ route('crew.requests.index', ['status' => 'pending']) }}" class="crew-nav-item {{ request()->routeIs('crew.requests.*') && request('status') === 'pending' ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Approval L2</span>
                        </a>
                        <a href="{{ route('crew.recap.index') }}" class="crew-nav-item {{ request()->routeIs('crew.recap.*') ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span>Rekap &amp; Kunci</span>
                        </a>
                    </div>
                </div>

                {{-- GROUP 4: MASTER DATA HR --}}
                <div>
                    <div class="crew-nav-group-label">Master Data</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('crew.sites.index') }}" class="crew-nav-item {{ request()->routeIs('crew.sites.*') ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><circle cx="12" cy="11" r="3"/></svg>
                            <span>Site Proyek</span>
                        </a>
                        <a href="{{ route('crew.workers.index') }}" class="crew-nav-item {{ request()->routeIs('crew.workers.*') ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                            <span>Pekerja &amp; Mutasi</span>
                        </a>
                        <a href="{{ route('crew.shifts.index') }}" class="crew-nav-item {{ request()->routeIs('crew.shifts.*') ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Shift &amp; Libur</span>
                        </a>
                    </div>
                </div>
                @endif

                {{-- GROUP 5: EKSEKUTIF --}}
                @if($crewUser->isManagementOrHr())
                <div>
                    <div class="crew-nav-group-label">Eksekutif</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('crew.director.index') }}" class="crew-nav-item {{ request()->routeIs('crew.director.*') ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            <span>Dashboard</span>
                        </a>
                        @if($crewUser->role === 'director')
                        <a href="{{ route('crew.recap.index') }}" class="crew-nav-item {{ request()->routeIs('crew.recap.*') ? 'is-active' : '' }}">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span>Rekap Absensi</span>
                        </a>
                        @endif
                    </div>
                </div>
                @endif
            </nav>

            {{-- Sidebar Footer: User & Icon Controls --}}
            <div class="p-3 border-t crew-border shrink-0 space-y-2.5">
                <div class="flex items-center gap-2.5 px-1">
                    @if($crewUser->photo_url)
                        <img src="{{ $crewUser->photo_url }}" alt="{{ $crewUser->name }}" class="w-7 h-7 rounded-md object-cover shrink-0 border crew-border">
                    @else
                        <span class="w-7 h-7 rounded-md text-[11px] font-bold flex items-center justify-center shrink-0" style="background: var(--surface-hover); color: var(--text);">
                            {{ strtoupper(substr($crewUser->name, 0, 2)) }}
                        </span>
                    @endif
                    <div class="min-w-0 leading-tight">
                        <div class="text-xs font-semibold truncate">{{ $crewUser->name }}</div>
                        <div class="text-[10px] crew-muted truncate uppercase">{{ $crewUser->role }} · {{ $crewUser->employee_number }}</div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1 border-t crew-border">
                    <div class="flex items-center gap-0.5">
                        @if($crewUser->isHrOrAbove())
                        <a href="{{ route('crew.settings.index') }}" class="crew-icon-btn" title="Pengaturan" aria-label="Pengaturan">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>
                        @endif

                        <button type="button" onclick="window.CrewTheme && window.CrewTheme.toggle()" class="crew-icon-btn" title="Ganti Tema" aria-label="Ganti Tema">
                            <svg class="w-4 h-4 crew-only-light" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                            <svg class="w-4 h-4 crew-only-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="5"/><path stroke-linecap="round" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('crew.logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="crew-icon-btn" title="Keluar" aria-label="Keluar">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Content Wrapper --}}
        <div class="crew-main-wrap flex-1 flex flex-col min-w-0">
            {{-- Minimal Top Bar (reserves space on left for single floating toggle button when hidden/mobile) --}}
            <header class="sticky top-0 z-30 h-16 pt-2 px-3 sm:px-6 flex items-center justify-between gap-2 no-print" style="background-color: color-mix(in srgb, var(--bg) 88%, transparent); backdrop-filter: blur(8px);">
                <div class="flex items-center gap-2 min-w-0 pl-11 lg:pl-10">
                    {{-- Compact Mobile Brand Icon --}}
                    <a href="{{ $crewUser->role === 'director' ? route('crew.director.index') : route('crew.home') }}" class="lg:hidden flex items-center gap-2 min-w-0">
                        <img src="{{ $iconLight }}" alt="FIXS" class="w-6 h-6 rounded object-contain crew-only-light border crew-border">
                        <img src="{{ $iconDark }}" alt="FIXS" class="w-6 h-6 rounded object-contain crew-only-dark">
                        <span class="text-xs font-semibold truncate">@yield('title', 'FIXS Crew')</span>
                    </a>
                </div>

                <div class="flex items-center gap-1.5">
                    <button id="crew-queue-indicator" type="button" onclick="window.CrewQueue && window.CrewQueue.flush(true)"
                        class="hidden items-center gap-1.5 px-2.5 h-8 rounded-lg text-xs font-medium border crew-border"
                        style="background: var(--surface);" title="Sinkronkan antrean offline" aria-label="Sinkronkan antrean offline">
                        <span class="dot dot-warn"></span>
                        <span data-queue-count>0</span>
                    </button>
                </div>
            </header>

            <main class="flex-1 max-w-6xl w-full mx-auto px-3 sm:px-6 pb-8 pt-1">
                @if(session('success'))
                    <div class="mb-4 px-3.5 py-2.5 rounded-lg border crew-border flex items-center gap-2 text-xs font-medium" style="background: var(--surface);">
                        <span class="dot dot-ok"></span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 px-3.5 py-2.5 rounded-lg border crew-border flex items-center gap-2 text-xs font-medium" style="background: var(--surface);">
                        <span class="dot dot-danger"></span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 px-3.5 py-2.5 rounded-lg border crew-border text-xs space-y-1" style="background: var(--surface);">
                        @foreach($errors->all() as $err)
                            <div class="flex items-center gap-2"><span class="dot dot-danger"></span><span>{{ $err }}</span></div>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @else
    <main class="max-w-7xl w-full mx-auto px-3 sm:px-6 py-5">
        @if(session('success'))
            <div class="mb-4 px-3.5 py-2.5 rounded-lg border crew-border flex items-center gap-2 text-xs font-medium max-w-sm mx-auto" style="background: var(--surface);">
                <span class="dot dot-ok"></span><span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 px-3.5 py-2.5 rounded-lg border crew-border flex items-center gap-2 text-xs font-medium max-w-sm mx-auto" style="background: var(--surface);">
                <span class="dot dot-danger"></span><span>{{ session('error') }}</span>
            </div>
        @endif
        @yield('content')
    </main>
    @endif

    {{-- Shared Photo Lightbox <dialog> --}}
    <dialog id="crew-photo-dialog" class="crew-dialog" closedby="any" aria-label="Preview Foto">
        <div class="p-3 flex items-center justify-between border-b crew-border">
            <span data-caption class="text-xs font-medium truncate">Foto Presensi</span>
            <form method="dialog">
                <button type="submit" class="crew-icon-btn" title="Tutup" aria-label="Tutup">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </form>
        </div>
        <div class="p-3 flex justify-center">
            <img src="" alt="Foto Presensi" class="max-h-[75vh] w-auto rounded-lg object-contain">
        </div>
    </dialog>

    @stack('scripts')
</body>
</html>
