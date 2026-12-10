@extends('crew.layouts.app')
@section('title', 'Master Pekerja')

@section('content')
@php
    $filterQuery = request()->only(['search', 'site_id', 'role', 'worker_type']);
@endphp
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-bold">Pekerja</h1>
            {{-- View Switcher: Tabel vs Profil ID Card --}}
            <div class="inline-flex items-center p-0.5 rounded-lg border crew-border text-xs" style="background: var(--surface);">
                <a href="{{ route('crew.workers.index', array_merge($filterQuery, ['view' => 'table'])) }}"
                   class="px-2.5 py-1 rounded-md transition {{ $viewMode === 'table' ? 'font-semibold' : 'crew-muted' }}"
                   @if($viewMode === 'table') style="background: var(--surface-hover); color: var(--text);" @endif>Tabel</a>
                <a href="{{ route('crew.workers.index', array_merge($filterQuery, ['view' => 'cards'])) }}"
                   class="px-2.5 py-1 rounded-md transition {{ $viewMode === 'cards' ? 'font-semibold' : 'crew-muted' }}"
                   @if($viewMode === 'cards') style="background: var(--surface-hover); color: var(--text);" @endif>ID Card</a>
            </div>
            @if($isSuperadmin && $viewMode === 'table')
            <button type="button" id="btn-toggle-all-creds" onclick="toggleAllCreds()" class="crew-icon-btn" title="Tampilkan / Sembunyikan Semua Sandi" aria-label="Toggle Semua Sandi">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </button>
            @endif
        </div>
        <div class="flex items-center gap-1.5">
            @if($viewMode === 'cards' && $cardWorkers->isNotEmpty())
                <button type="button" onclick="window.CrewIdCardDeck.downloadCurrent(this)" class="crew-icon-btn border crew-border" title="Download ID Card Individu (PNG)" aria-label="Download ID Card Individu">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                </button>
                <button type="button" onclick="window.CrewIdCardDeck.downloadBatchZip(this)" class="crew-icon-btn border crew-border" title="Download Batch ID Card (.zip PNG)" aria-label="Download Batch ID Card ZIP">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </button>
                <a href="{{ route('crew.workers.id-cards.batch', $filterQuery) }}" target="_blank" class="crew-icon-btn border crew-border" title="Cetak / Batch PDF (A4 Siap Potong)" aria-label="Cetak Batch PDF">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                </a>
            @endif
            <button type="button" onclick="openWorkerModal()" class="crew-btn-primary px-3.5 py-1.5 text-xs">Tambah</button>
        </div>
    </div>

    <form method="GET" action="{{ route('crew.workers.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">
        <input type="hidden" name="view" value="{{ $viewMode }}">
        <input name="search" value="{{ request('search') }}" class="crew-input lg:col-span-2" placeholder="Cari NIP / nama / HP...">
        <select name="site_id" class="crew-input" onchange="this.form.submit()">
            <option value="">Semua Site</option>
            @foreach($sites as $s)
                <option value="{{ $s->id }}" @selected(request('site_id') == $s->id)>{{ $s->site_code }} — {{ $s->site_name }}</option>
            @endforeach
        </select>
        <select name="role" class="crew-input" onchange="this.form.submit()">
            <option value="">Semua Peran</option>
            @foreach(['worker', 'supervisor', 'hr', 'director', 'superadmin'] as $r)
                <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        <select name="worker_type" class="crew-input" onchange="this.form.submit()">
            <option value="">Semua Tipe</option>
            @foreach(['daily' => 'Harian', 'contract' => 'Kontrak', 'staff' => 'Staff', 'supervisor' => 'Mandor'] as $tk => $tl)
                <option value="{{ $tk }}" @selected(request('worker_type') === $tk)>{{ $tl }}</option>
            @endforeach
        </select>
    </form>

    @if($viewMode === 'cards')
        {{-- Portrait ID Card Orbital Carousel View --}}
        @if($cardWorkers->isEmpty())
            <div class="crew-card p-10 text-center text-xs crew-muted">Tidak ada karyawan pada filter ini.</div>
        @else
            <div id="idcard-stage" class="orbital-stage">
                <div class="orbital-ring" aria-hidden="true"></div>

                <div class="orbital-deck">
                    @foreach($cardWorkers as $idx => $cw)
                    <div class="orbital-card" data-idx="{{ $idx }}">
                        {{-- Frosta Orange Wave Graphics --}}
                        <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 268 426" fill="none" preserveAspectRatio="none">
                            <circle cx="242" cy="48" r="70" fill="#F97316" fill-opacity="0.09"/>
                            <path d="M-12 288 C 52 242, 156 328, 280 262 L 280 436 L -12 436 Z" fill="#F97316" fill-opacity="0.11"/>
                            <path d="M-12 336 C 72 294, 172 378, 280 318 L 280 436 L -12 436 Z" fill="#F97316" fill-opacity="0.18"/>
                        </svg>

                        <div class="relative z-10 h-full flex flex-col justify-between p-3.5 sm:p-4">
                            <div>
                                {{-- Lanyard punch slot --}}
                                <div class="w-12 h-1.5 sm:h-2 rounded-full mx-auto mb-2.5 border" style="background: #09090B; border-color: rgba(255,255,255,0.16);"></div>

                                {{-- Official Frosta Logo + Role --}}
                                <div class="flex items-center justify-between gap-2 mb-2.5 sm:mb-3">
                                    <img src="{{ asset('storage/crew_branding/frosta-logo-dark.png') }}" alt="FIXS Frosta" class="h-4 w-auto object-contain">
                                    <span class="text-[10px] font-bold tracking-widest uppercase" style="color: #FB923C;">{{ $cw->role }}</span>
                                </div>

                                {{-- Portrait Avatar Frame --}}
                                <div class="mx-auto w-[96px] h-[110px] sm:w-[108px] sm:h-[122px] rounded-xl p-[2.5px] mb-2.5" style="background: linear-gradient(145deg, #F97316, #3F3F46);">
                                    <div class="w-full h-full rounded-[10px] overflow-hidden bg-zinc-800 flex items-center justify-center">
                                        @if($cw->photo_url)
                                            <img src="{{ $cw->photo_url }}" alt="{{ $cw->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-3xl font-extrabold text-zinc-100">{{ strtoupper(substr($cw->name, 0, 2)) }}</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Name (explicit break after full name, word-boundary wrap only), Job, NIP --}}
                                @php $cardName = $cw->splitCardName(); @endphp
                                <div class="text-center px-1">
                                    <div class="text-[13.5px] sm:text-sm font-extrabold leading-tight text-white" style="text-wrap: balance; word-break: keep-all; overflow-wrap: break-word;">{{ $cardName['primary'] }}</div>
                                    @if($cardName['secondary'])
                                        <div class="text-[11px] font-semibold leading-tight text-zinc-300 mt-0.5" style="text-wrap: balance; word-break: keep-all; overflow-wrap: break-word;">{{ $cardName['secondary'] }}</div>
                                    @endif
                                    <div class="text-[10.5px] sm:text-[11px] text-zinc-400 leading-tight mt-1 truncate">{{ $cw->job_title ?: ucfirst($cw->role) }}</div>
                                    <div class="mt-2">
                                        <span class="inline-block font-mono text-[11px] sm:text-xs font-bold tracking-wider px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-md"
                                              style="background: rgba(249,115,22,0.16); border: 1px solid rgba(249,115,22,0.5); color: #FDBA74;">
                                            {{ $cw->employee_number }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Bottom Metadata & Footer --}}
                            <div class="space-y-1.5">
                                <div class="grid grid-cols-2 gap-2 pt-2 border-t text-[10px]" style="border-color: rgba(255,255,255,0.12);">
                                    <div class="min-w-0">
                                        <div class="text-[9px] uppercase tracking-wider text-zinc-500">Site Proyek</div>
                                        <div class="font-semibold text-zinc-200 truncate">{{ $cw->activeSite?->site_code ?? 'HQ' }} · {{ $cw->activeSite?->island_region ?? 'Pusat' }}</div>
                                    </div>
                                    <div class="min-w-0 text-right">
                                        <div class="text-[9px] uppercase tracking-wider text-zinc-500">Regu / Tipe</div>
                                        <div class="font-semibold text-zinc-200 truncate">{{ $cw->team_name ?: ucfirst($cw->worker_type) }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between text-[9px] font-semibold tracking-wider text-zinc-400 pt-0.5">
                                    <span>PT FROSTA INTI KREASI</span>
                                    <span style="color: #FB923C;">fixs.co.id</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Bottom Pagination Strip + Download Actions --}}
            <div class="crew-card px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <div id="idcard-active-name" class="text-sm font-semibold truncate">{{ $cardWorkers->first()->name }}</div>
                    <div id="idcard-active-meta" class="text-xs crew-muted truncate">{{ $cardWorkers->first()->employee_number }} · {{ $cardWorkers->first()->activeSite?->site_code ?? 'HQ' }}</div>
                </div>

                @if($cardWorkers->count() <= 20)
                <div class="flex items-center gap-1.5">
                    @foreach($cardWorkers as $idx => $cw)
                        <button type="button" class="idcard-dot {{ $idx === 0 ? 'is-active' : '' }}" data-idx="{{ $idx }}"
                                onclick="window.CrewIdCardDeck.goTo({{ $idx }})" title="{{ $cw->name }}" aria-label="{{ $cw->name }}"></button>
                    @endforeach
                </div>
                @endif

                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.CrewIdCardDeck.downloadCurrent(this)" class="crew-btn-primary px-3 py-1.5 text-xs">Download PNG</button>
                    <button type="button" onclick="window.CrewIdCardDeck.downloadBatchZip(this)" class="crew-btn-ghost px-3 py-1.5 text-xs font-medium">Batch ZIP</button>
                    <a href="{{ route('crew.workers.id-cards.batch', $filterQuery) }}" target="_blank" class="crew-btn-ghost px-3 py-1.5 text-xs font-medium">Batch PDF</a>
                </div>
            </div>
        @endif
    @else
    <div tabindex="0" role="region" aria-label="Daftar Pekerja" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr>
                    @if($isSuperadmin)<th>ID</th>@endif
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Peran / Tipe</th>
                    <th>Site Aktif</th>
                    <th>Shift</th>
                    @if($isSuperadmin)<th>Sandi / PIN</th>@endif
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($workers as $w)
                <tr>
                    @if($isSuperadmin)
                    <td class="font-mono text-xs crew-muted tabular-nums">#{{ $w->id }}</td>
                    @endif
                    <th class="sticky-col font-mono text-xs whitespace-nowrap">{{ $w->employee_number }}</th>
                    <td>
                        <div class="flex items-center gap-2.5">
                            @if($w->photo_url)
                                <button type="button" onclick="window.CrewPhoto.open('{{ $w->photo_url }}', '{{ addslashes($w->name) }} ({{ $w->employee_number }})')" class="shrink-0 rounded-md overflow-hidden border crew-border w-8 h-8 cursor-pointer" title="Lihat Foto">
                                    <img src="{{ $w->photo_url }}" alt="{{ $w->name }}" class="w-full h-full object-cover">
                                </button>
                            @else
                                <span class="w-8 h-8 rounded-md text-[11px] font-bold flex items-center justify-center shrink-0 border crew-border" style="background: var(--bg); color: var(--muted);">
                                    {{ strtoupper(substr($w->name, 0, 2)) }}
                                </span>
                            @endif
                            <div class="min-w-0">
                                <div class="font-medium truncate">{{ $w->name }}</div>
                                <div class="text-[11px] crew-muted truncate">{{ $w->job_title ?: '-' }}{{ $w->team_name ? ' · ' . $w->team_name : '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-xs whitespace-nowrap">{{ $w->role }} · <span class="crew-muted">{{ $w->worker_type }}</span></td>
                    <td class="whitespace-nowrap">{{ $w->activeSite?->site_code ?? '-' }}</td>
                    <td class="text-xs crew-muted whitespace-nowrap">{{ $w->defaultShift?->shift_code ?? '-' }}</td>
                    @if($isSuperadmin)
                    <td class="whitespace-nowrap">
                        @php
                            $plainPass = $w->decrypted_password;
                            $plainPin = $w->decrypted_pin;
                        @endphp
                        <div class="flex items-center gap-1">
                            <div class="font-mono text-xs">
                                <span class="cred-secret" data-secret="{{ $plainPass ?? '—' }}" data-pin="{{ $plainPin ?? '' }}" data-revealed="0">••••••••</span>
                                @if($plainPin)
                                    <span class="text-[10px] crew-muted cred-pin-view hidden ml-1">(PIN: {{ $plainPin }})</span>
                                @endif
                            </div>
                            @if($plainPass)
                            <button type="button" onclick="toggleRowCred(this)" class="crew-icon-btn w-6 h-6" title="Tampilkan Sandi" aria-label="Tampilkan Sandi">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                            <button type="button" onclick="copyText('{{ addslashes($w->employee_number . ' / ' . $plainPass . ($plainPin ? ' (PIN: ' . $plainPin . ')' : '')) }}', this)" class="crew-icon-btn w-6 h-6" title="Salin NIP & Sandi" aria-label="Salin Kredensial">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="13" height="13" rx="2"/><path stroke-linecap="round" d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                            </button>
                            @endif
                        </div>
                    </td>
                    @endif
                    <td><span class="dot {{ $w->is_active ? 'dot-ok' : 'dot-muted' }}" title="{{ $w->is_active ? 'Aktif' : 'Nonaktif' }}"></span></td>
                    <td>
                        <div class="flex items-center gap-0.5">
                            <button type="button" onclick="openWorkerModal({{ \Illuminate\Support\Js::from([
                                'id' => $w->id,
                                'employee_number' => $w->employee_number,
                                'name' => $w->name,
                                'phone' => $w->phone,
                                'role' => $w->role,
                                'worker_type' => $w->worker_type,
                                'job_title' => $w->job_title,
                                'team_name' => $w->team_name,
                                'default_shift_id' => $w->default_shift_id,
                                'photo_url' => $w->photo_url,
                            ]) }})" class="crew-icon-btn" title="Edit" aria-label="Edit">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button type="button" onclick="openMutateModal({{ \Illuminate\Support\Js::from($w->only(['id', 'name', 'active_site_id', 'default_shift_id', 'job_title'])) }})" class="crew-icon-btn" title="Mutasi Site" aria-label="Mutasi Site">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            </button>
                            <button type="button" onclick="openResetModal({{ $w->id }}, '{{ addslashes($w->name) }}')" class="crew-icon-btn" title="Reset Sandi" aria-label="Reset Sandi">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            </button>
                            <form method="POST" action="{{ route('crew.workers.toggle', $w) }}">
                                @csrf
                                <button type="submit" class="crew-icon-btn" title="{{ $w->is_active ? 'Nonaktifkan' : 'Aktifkan' }}" aria-label="Toggle Aktif">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636a9 9 0 11-12.728 0M12 3v9"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="{{ $isSuperadmin ? 9 : 7 }}" class="text-center crew-muted py-8">Tidak ada pekerja.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $workers->links() }}</div>
    @endif
</div>

{{-- Create / Edit Worker Modal (Photo: Live Cam + File Picker + Drag & Drop + Copy Paste) --}}
<dialog id="worker-dialog" class="crew-dialog" closedby="any" aria-labelledby="worker-modal-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="worker-modal-title" class="text-sm font-bold">Tambah Pekerja</h1>
        <form method="dialog"><button type="submit" class="crew-icon-btn" aria-label="Tutup"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button></form>
    </div>
    <form id="worker-form" method="POST" action="{{ route('crew.workers.store') }}" enctype="multipart/form-data" class="p-4 space-y-3">
        @csrf
        <input type="hidden" name="_method" id="wf-method" value="POST">
        <input type="hidden" name="photo_base64" id="wf-photo-b64">

        {{-- Photo Zone: Live Camera + Pilih File + Drag & Drop + Paste (Ctrl+V) --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs crew-muted">Foto Profil</span>
                <div class="flex items-center gap-1">
                    <button type="button" id="wf-cam-btn" class="crew-icon-btn w-7 h-7" title="Ambil Foto Langsung (Kamera)" aria-label="Ambil Foto Langsung">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                    </button>
                    <button type="button" id="wf-file-btn" class="crew-icon-btn w-7 h-7" title="Pilih File" aria-label="Pilih File">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    </button>
                    <button type="button" id="wf-clear-photo" class="hidden crew-icon-btn w-7 h-7" title="Hapus Pilihan Foto" aria-label="Hapus Foto">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <input type="file" id="wf-photo-file" name="photo" accept="image/jpeg,image/png,image/webp" class="hidden">

            {{-- Live Camera Panel --}}
            <div id="wf-cam-panel" class="hidden space-y-2">
                <div class="relative rounded-lg overflow-hidden border crew-border bg-black aspect-[4/3]">
                    <video id="wf-video" playsinline autoplay muted class="w-full h-full object-cover"></video>
                    <button type="button" id="wf-flip-cam" class="absolute top-2 right-2 crew-icon-btn" style="background: rgba(9,9,11,0.65); color: #FAFAFA;" title="Balik Kamera" aria-label="Balik Kamera">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </button>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="wf-snap-btn" class="crew-btn-primary flex-1 py-1.5 text-xs">Jepret</button>
                    <button type="button" id="wf-cancel-cam" class="crew-btn-ghost px-3 py-1.5 text-xs">Batal</button>
                </div>
            </div>

            {{-- Dropzone / Preview --}}
            <div id="wf-dropzone" tabindex="0" class="rounded-lg border border-dashed crew-border p-3 flex items-center gap-3 cursor-pointer transition" style="background: var(--bg);">
                <div id="wf-thumb-wrap" class="w-12 h-12 rounded-lg overflow-hidden border crew-border flex items-center justify-center shrink-0" style="background: var(--surface);">
                    <img id="wf-preview-img" src="" alt="Preview" class="hidden w-full h-full object-cover">
                    <svg id="wf-placeholder-ico" class="w-5 h-5 crew-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div class="min-w-0 text-xs">
                    <div id="wf-drop-label" class="font-medium truncate">Pilih file, drag &amp; drop, atau Ctrl+V</div>
                    <div class="text-[11px] crew-muted">Atau klik ikon kamera di kanan atas</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label class="block text-xs crew-muted mb-1">Peran</label>
                <select id="wf-role" name="role" class="crew-input">
                    <option value="worker">Worker (WRK)</option>
                    <option value="supervisor">Supervisor (Mandor)</option>
                    <option value="hr">HR</option>
                    <option value="director">Director</option>
                    @if($isSuperadmin)
                    <option value="superadmin">Superadmin</option>
                    @endif
                </select>
            </div>
            <div>
                <label class="block text-xs crew-muted mb-1">Tipe</label>
                <select id="wf-type" name="worker_type" class="crew-input">
                    <option value="daily">Harian</option>
                    <option value="contract">Kontrak</option>
                    <option value="staff">Staff</option>
                    <option value="supervisor">Mandor</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label class="flex items-center justify-between text-xs crew-muted mb-1">
                    <span>NIP</span>
                    <span id="wf-nip-auto-hint" class="text-[10px]">Otomatis</span>
                </label>
                <input id="wf-nip" name="employee_number" class="crew-input font-mono text-xs">
            </div>
            <div><label class="block text-xs crew-muted mb-1">No. HP</label><input id="wf-phone" name="phone" class="crew-input"></div>
        </div>

        <div><label class="block text-xs crew-muted mb-1">Nama</label><input id="wf-name" name="name" required class="crew-input"></div>

        <div class="grid grid-cols-2 gap-2.5">
            <div><label class="block text-xs crew-muted mb-1">Jabatan</label><input id="wf-job" name="job_title" class="crew-input"></div>
            <div><label class="block text-xs crew-muted mb-1">Regu</label><input id="wf-team" name="team_name" class="crew-input"></div>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <div id="wf-site-wrap">
                <label class="block text-xs crew-muted mb-1">Site Awal</label>
                <select id="wf-site" name="active_site_id" class="crew-input">
                    <option value="">-</option>
                    @foreach($sites as $s)
                        <option value="{{ $s->id }}">{{ $s->site_code }} — {{ $s->site_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs crew-muted mb-1">Shift Default</label>
                <select id="wf-shift" name="default_shift_id" class="crew-input">
                    <option value="">-</option>
                    @foreach($shifts as $sh)
                        <option value="{{ $sh->id }}">{{ $sh->shift_code }} ({{ substr($sh->start_time, 0, 5) }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <div id="wf-pass-wrap" class="col-span-2"><label class="block text-xs crew-muted mb-1">Password</label><input id="wf-pass" name="password" type="password" minlength="6" class="crew-input"></div>
            <div id="wf-pin-wrap" class="hidden"><label class="block text-xs crew-muted mb-1">PIN Mandor (4-6 digit)</label><input id="wf-pin" name="supervisor_pin" type="password" inputmode="numeric" maxlength="6" class="crew-input" placeholder="Opsional"></div>
        </div>

        <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Simpan</button>
    </form>
</dialog>

{{-- Mutate Site Modal --}}
<dialog id="mutate-dialog" class="crew-dialog" closedby="any" aria-labelledby="mutate-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="mutate-title" class="text-sm font-bold">Mutasi Site</h1>
        <form method="dialog"><button type="submit" class="crew-icon-btn" aria-label="Tutup"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button></form>
    </div>
    <form id="mutate-form" method="POST" class="p-4 space-y-3">
        @csrf
        <div>
            <label class="block text-xs crew-muted mb-1">Site Tujuan</label>
            <select name="new_site_id" required class="crew-input">
                @foreach($sites as $s)
                    <option value="{{ $s->id }}">{{ $s->site_code }} — {{ $s->site_name }} ({{ $s->timezone_label }})</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <div><label class="block text-xs crew-muted mb-1">Tanggal Efektif</label><input type="date" name="start_date" value="{{ now('Asia/Jakarta')->toDateString() }}" required class="crew-input"></div>
            <div>
                <label class="block text-xs crew-muted mb-1">Shift Baru</label>
                <select name="new_shift_id" class="crew-input">
                    <option value="">Tetap</option>
                    @foreach($shifts as $sh)<option value="{{ $sh->id }}">{{ $sh->shift_code }}</option>@endforeach
                </select>
            </div>
        </div>
        <div><label class="block text-xs crew-muted mb-1">Catatan</label><input name="notes" class="crew-input" placeholder="Mutasi progres proyek"></div>
        <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Mutasi</button>
    </form>
</dialog>

{{-- Reset Password Modal --}}
<dialog id="reset-dialog" class="crew-dialog" closedby="any" aria-labelledby="reset-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="reset-title" class="text-sm font-bold">Reset Sandi</h1>
        <form method="dialog"><button type="submit" class="crew-icon-btn" aria-label="Tutup"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button></form>
    </div>
    <form id="reset-form" method="POST" class="p-4 space-y-3">
        @csrf
        <div><label class="block text-xs crew-muted mb-1">Sandi Baru (min. 6 karakter)</label><input name="new_password" type="password" minlength="6" required class="crew-input"></div>
        <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Simpan</button>
    </form>
</dialog>
@endsection

@push('scripts')
@if($viewMode === 'cards' && $cardWorkers->isNotEmpty())
<script src="{{ asset('js/crew-idcard.js') }}?v={{ filemtime(public_path('js/crew-idcard.js')) }}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const CARD_WORKERS = {!! json_encode($cardWorkers->map(fn($cw) => [
        'id' => $cw->id,
        'employee_number' => $cw->employee_number,
        'name' => $cw->name,
        'initials' => strtoupper(substr($cw->name, 0, 2)),
        'role' => $cw->role,
        'job_title' => $cw->job_title ?: ucfirst($cw->role),
        'photo_url' => $cw->photo_url,
        'site_label' => ($cw->activeSite?->site_code ?? 'HQ') . ' · ' . ($cw->activeSite?->island_region ?? 'Pusat'),
        'team_label' => $cw->team_name ?: ucfirst($cw->worker_type),
    ])->values()) !!};
    window.CrewIdCardDeck.init(CARD_WORKERS, {!! json_encode(asset('storage/crew_branding/frosta-logo-dark.png')) !!});
});
</script>
@endif
<script>
const NEXT_WORKER_NIP = {!! json_encode($nextWorkerNip) !!};
let isEditMode = false;
let wfFacing = 'user';

// --- Superadmin Credential Reveal & Copy ---
window.toggleRowCred = function (btn) {
    const cell = btn.closest('td');
    const sec = cell.querySelector('.cred-secret');
    const pinEl = cell.querySelector('.cred-pin-view');
    const revealed = sec.dataset.revealed === '1';
    sec.textContent = revealed ? '••••••••' : sec.dataset.secret;
    sec.dataset.revealed = revealed ? '0' : '1';
    if (pinEl) pinEl.classList.toggle('hidden', revealed);
};

let allRevealed = false;
window.toggleAllCreds = function () {
    allRevealed = !allRevealed;
    document.querySelectorAll('.cred-secret').forEach((sec) => {
        sec.textContent = allRevealed ? sec.dataset.secret : '••••••••';
        sec.dataset.revealed = allRevealed ? '1' : '0';
        const pinEl = sec.closest('td')?.querySelector('.cred-pin-view');
        if (pinEl) pinEl.classList.toggle('hidden', !allRevealed);
    });
};

window.copyText = function (text, btn) {
    navigator.clipboard?.writeText(text).then(() => {
        const orig = btn.title;
        btn.title = 'Tersalin!';
        btn.style.color = 'var(--ok)';
        setTimeout(() => { btn.title = orig; btn.style.color = ''; }, 1200);
    }).catch(() => {});
};

// --- Auto NIP (only for Worker) + Conditional PIN Mandor (only for Supervisor / HR / Superadmin) ---
function syncNipFieldState() {
    const roleEl = document.getElementById('wf-role');
    const nipEl = document.getElementById('wf-nip');
    const hintEl = document.getElementById('wf-nip-auto-hint');
    const pinWrap = document.getElementById('wf-pin-wrap');
    const pinInput = document.getElementById('wf-pin');
    const passWrap = document.getElementById('wf-pass-wrap');

    const needsPin = ['supervisor', 'hr', 'superadmin'].includes(roleEl.value);
    pinWrap.classList.toggle('hidden', !needsPin);
    if (!needsPin) {
        pinInput.value = '';
        passWrap.classList.add('col-span-2');
    } else {
        passWrap.classList.toggle('col-span-2', isEditMode);
        pinWrap.classList.toggle('col-span-2', isEditMode);
    }

    if (isEditMode) {
        nipEl.readOnly = false;
        nipEl.required = true;
        hintEl.classList.add('hidden');
        return;
    }
    if (roleEl.value === 'worker') {
        nipEl.value = NEXT_WORKER_NIP;
        nipEl.readOnly = true;
        nipEl.required = false;
        hintEl.classList.remove('hidden');
    } else {
        if (nipEl.value === NEXT_WORKER_NIP) nipEl.value = '';
        nipEl.readOnly = false;
        nipEl.required = true;
        nipEl.placeholder = roleEl.value === 'supervisor' ? 'MANDOR-02' : 'HR002 / DIR002';
        hintEl.classList.add('hidden');
    }
}
document.getElementById('wf-role')?.addEventListener('change', syncNipFieldState);

// --- Photo Uploader: Live Cam + File Picker + Drag & Drop + Copy-Paste ---
const dlgWorker = document.getElementById('worker-dialog');
const fileInput = document.getElementById('wf-photo-file');
const b64Input = document.getElementById('wf-photo-b64');
const dropzone = document.getElementById('wf-dropzone');
const previewImg = document.getElementById('wf-preview-img');
const placeholderIco = document.getElementById('wf-placeholder-ico');
const dropLabel = document.getElementById('wf-drop-label');
const clearBtn = document.getElementById('wf-clear-photo');
const camPanel = document.getElementById('wf-cam-panel');
const wfVideo = document.getElementById('wf-video');

function showPhotoPreview(src, labelText) {
    previewImg.src = src;
    previewImg.classList.remove('hidden');
    placeholderIco.classList.add('hidden');
    dropLabel.textContent = labelText || 'Foto siap disimpan';
    clearBtn.classList.remove('hidden');
}

function resetPhotoPreview() {
    fileInput.value = '';
    b64Input.value = '';
    previewImg.src = '';
    previewImg.classList.add('hidden');
    placeholderIco.classList.remove('hidden');
    dropLabel.textContent = 'Pilih file, drag & drop, atau Ctrl+V';
    clearBtn.classList.add('hidden');
    closeWorkerCam();
}

function closeWorkerCam() {
    camPanel.classList.add('hidden');
    dropzone.classList.remove('hidden');
    window.CrewCamera?.stop();
}

function loadImageFile(file, sourceLabel) {
    if (!file || !file.type.startsWith('image/')) return;
    const reader = new FileReader();
    reader.onload = () => {
        b64Input.value = reader.result;
        fileInput.value = '';
        const kb = Math.round(file.size / 1024);
        showPhotoPreview(reader.result, `${sourceLabel} (${kb} KB)`);
    };
    reader.readAsDataURL(file);
}

document.getElementById('wf-file-btn')?.addEventListener('click', () => fileInput.click());
dropzone?.addEventListener('click', () => fileInput.click());
clearBtn?.addEventListener('click', resetPhotoPreview);

fileInput?.addEventListener('change', (e) => {
    const f = e.target.files?.[0];
    if (f) loadImageFile(f, f.name);
});

// Drag & Drop
['dragenter', 'dragover'].forEach((ev) => {
    dropzone?.addEventListener(ev, (e) => {
        e.preventDefault();
        dropzone.style.borderColor = 'var(--text)';
        dropzone.style.background = 'var(--surface-hover)';
    });
});
['dragleave', 'drop'].forEach((ev) => {
    dropzone?.addEventListener(ev, (e) => {
        e.preventDefault();
        dropzone.style.borderColor = '';
        dropzone.style.background = 'var(--bg)';
    });
});
dropzone?.addEventListener('drop', (e) => {
    const f = e.dataTransfer?.files?.[0];
    if (f) loadImageFile(f, f.name);
});

// Copy & Paste (Ctrl+V) anywhere while worker modal is open
document.addEventListener('paste', (e) => {
    if (!dlgWorker?.open) return;
    const items = e.clipboardData?.items || [];
    for (const item of items) {
        if (item.type && item.type.startsWith('image/')) {
            const f = item.getAsFile();
            if (f) {
                e.preventDefault();
                loadImageFile(f, 'Foto dari Clipboard');
                break;
            }
        }
    }
});

// Live Camera capture inside modal
document.getElementById('wf-cam-btn')?.addEventListener('click', async () => {
    dropzone.classList.add('hidden');
    camPanel.classList.remove('hidden');
    try {
        await window.CrewCamera.start(wfVideo, wfFacing);
    } catch (err) {
        closeWorkerCam();
        dropLabel.textContent = err.message;
    }
});
document.getElementById('wf-flip-cam')?.addEventListener('click', async () => {
    wfFacing = wfFacing === 'user' ? 'environment' : 'user';
    try { await window.CrewCamera.start(wfVideo, wfFacing); } catch {}
});
document.getElementById('wf-cancel-cam')?.addEventListener('click', closeWorkerCam);
document.getElementById('wf-snap-btn')?.addEventListener('click', () => {
    const { dataUrl, sizeKb } = window.CrewCamera.captureCompressed(wfVideo, []);
    b64Input.value = dataUrl;
    fileInput.value = '';
    closeWorkerCam();
    showPhotoPreview(dataUrl, `Foto Kamera (${sizeKb} KB)`);
});
dlgWorker?.addEventListener('close', closeWorkerCam);

// --- Open Create / Edit Modal ---
window.openWorkerModal = function (w = null) {
    const form = document.getElementById('worker-form');
    resetPhotoPreview();

    if (w) {
        isEditMode = true;
        form.action = `{{ url('/crew-site/workers') }}/${w.id}`;
        document.getElementById('wf-method').value = 'PUT';
        document.getElementById('worker-modal-title').textContent = 'Edit Pekerja';
        document.getElementById('wf-nip').value = w.employee_number;
        document.getElementById('wf-phone').value = w.phone || '';
        document.getElementById('wf-name').value = w.name;
        document.getElementById('wf-role').value = w.role;
        document.getElementById('wf-type').value = w.worker_type;
        document.getElementById('wf-job').value = w.job_title || '';
        document.getElementById('wf-team').value = w.team_name || '';
        document.getElementById('wf-shift').value = w.default_shift_id || '';
        document.getElementById('wf-pass-wrap').classList.add('hidden');
        document.getElementById('wf-pass').required = false;
        document.getElementById('wf-site-wrap').classList.add('hidden');
        if (w.photo_url) {
            showPhotoPreview(w.photo_url, 'Foto tersimpan (ganti opsional)');
            clearBtn.classList.add('hidden');
        }
    } else {
        isEditMode = false;
        form.action = `{{ route('crew.workers.store') }}`;
        document.getElementById('wf-method').value = 'POST';
        document.getElementById('worker-modal-title').textContent = 'Tambah Pekerja';
        form.reset();
        document.getElementById('wf-role').value = 'worker';
        document.getElementById('wf-pass-wrap').classList.remove('hidden');
        document.getElementById('wf-pass').required = true;
        document.getElementById('wf-site-wrap').classList.remove('hidden');
    }

    syncNipFieldState();
    dlgWorker.showModal();
};

window.openMutateModal = function (w) {
    const dlg = document.getElementById('mutate-dialog');
    document.getElementById('mutate-title').textContent = `Mutasi · ${w.name}`;
    document.getElementById('mutate-form').action = `{{ url('/crew-site/workers') }}/${w.id}/mutate`;
    dlg.showModal();
};

window.openResetModal = function (id, name) {
    const dlg = document.getElementById('reset-dialog');
    document.getElementById('reset-title').textContent = `Reset Sandi · ${name}`;
    document.getElementById('reset-form').action = `{{ url('/crew-site/workers') }}/${id}/reset-password`;
    dlg.showModal();
};
</script>
@endpush
