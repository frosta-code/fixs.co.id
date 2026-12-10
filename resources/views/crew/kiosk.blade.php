@extends('crew.layouts.app')
@section('title', 'Mode Mandor')

@section('content')
@if(!$unlocked)
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="crew-card w-full max-w-xs p-6 space-y-5 text-center">
        <div class="mx-auto w-10 h-10 rounded-full border crew-border flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path stroke-linecap="round" d="M7 11V7a5 5 0 0110 0v4"/></svg>
        </div>
        <h1 class="text-base font-bold">{{ $hasPin ? 'PIN Mode Mandor' : 'Buat PIN Mandor' }}</h1>
        <form method="POST" action="{{ route('crew.kiosk.unlock') }}" class="space-y-4">
            @csrf
            <input name="pin" type="password" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" required autofocus
                class="crew-input text-center text-xl tracking-[0.4em] font-bold" placeholder="••••">
            <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Buka</button>
        </form>
    </div>
</div>
@else
<div class="space-y-4">
    {{-- Top Toolbar --}}
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2 min-w-0">
            <h1 class="text-lg font-bold">Mode Mandor</h1>
            <span class="text-xs crew-muted tabular-nums">{{ $todayLocal }}</span>
        </div>

        <div class="flex items-center gap-1.5">
            @if($sites->count() > 1)
            <form method="GET" action="{{ route('crew.kiosk.index') }}">
                <select name="site_id" onchange="this.form.submit()" class="crew-input py-1.5 text-xs w-auto">
                    @foreach($sites as $s)
                        <option value="{{ $s->id }}" @selected($site && $site->id === $s->id)>{{ $s->site_code }} — {{ $s->site_name }}</option>
                    @endforeach
                </select>
            </form>
            @endif

            <button type="button" onclick="document.getElementById('standby-dialog').showModal()" class="crew-icon-btn" title="Tandai Standby / Cuaca Massal" aria-label="Tandai Standby Cuaca">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
            </button>

            <form method="POST" action="{{ route('crew.kiosk.lock') }}">
                @csrf
                <button type="submit" class="crew-icon-btn" title="Kunci Mode Mandor" aria-label="Kunci Mode Mandor">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path stroke-linecap="round" d="M7 11V7a5 5 0 0110 0v4"/></svg>
                </button>
            </form>
        </div>
    </div>

    {{-- Search & Regu Filter --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
        <input id="kiosk-search" type="search" class="crew-input sm:col-span-2" placeholder="Cari nama / NIP...">
        <select id="kiosk-team" class="crew-input">
            <option value="">Semua Regu</option>
            @foreach($teams as $t)
                <option value="{{ strtolower($t) }}">{{ $t }}</option>
            @endforeach
        </select>
    </div>

    {{-- Worker List --}}
    <div id="kiosk-worker-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
        @forelse($workers as $w)
        @php
            $att = $todayMap->get($w->id);
            $st = !$att ? 'none' : ($att->day_status === 'standby_weather' ? 'standby' : ($att->clock_out_utc ? 'out' : 'in'));
            $dotClass = match($st) {
                'in' => 'dot-ok',
                'out' => 'dot-muted',
                'standby' => 'dot-info',
                default => 'dot-warn',
            };
            $stLabel = match($st) {
                'in' => 'Masuk ' . ($att->clock_in_local ?? ''),
                'out' => ($att->clock_in_local ?? '') . ' – ' . ($att->clock_out_local ?? ''),
                'standby' => 'Standby / Cuaca',
                default => 'Belum Masuk',
            };
        @endphp
        <div class="crew-card p-4 flex items-center justify-between gap-3 kiosk-worker-item"
             data-name="{{ strtolower($w->name . ' ' . $w->employee_number) }}"
             data-team="{{ strtolower($w->team_name ?? '') }}">
            <div class="min-w-0">
                <div class="text-sm font-semibold truncate">{{ $w->name }}</div>
                <div class="text-xs crew-muted truncate">{{ $w->employee_number }}{{ $w->team_name ? ' · ' . $w->team_name : '' }}</div>
                <div class="flex items-center gap-1.5 mt-1.5 text-xs">
                    <span class="dot {{ $dotClass }}"></span>
                    <span class="crew-muted tabular-nums">{{ $stLabel }}</span>
                </div>
            </div>
            <div class="shrink-0 flex items-center gap-1">
                @if($st === 'none')
                <button type="button" class="crew-btn-primary px-3 py-1.5 text-xs kiosk-capture-btn"
                    data-user-id="{{ $w->id }}" data-user-name="{{ $w->name }}" data-user-nip="{{ $w->employee_number }}" data-action="clock_in">
                    Masuk
                </button>
                @elseif($st === 'in')
                <button type="button" class="crew-btn-ghost px-3 py-1.5 text-xs font-semibold kiosk-capture-btn"
                    data-user-id="{{ $w->id }}" data-user-name="{{ $w->name }}" data-user-nip="{{ $w->employee_number }}" data-action="clock_out">
                    Pulang
                </button>
                @endif
            </div>
        </div>
        @empty
        <div class="crew-card p-6 text-center text-xs crew-muted col-span-full">Tidak ada pekerja aktif di site ini.</div>
        @endforelse
    </div>
</div>

{{-- Kiosk Camera Capture Modal --}}
<dialog id="kiosk-capture-dialog" class="crew-dialog" aria-labelledby="kiosk-cap-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="kiosk-cap-title" class="text-sm font-bold">Absen Pekerja</h1>
        <form method="dialog">
            <button type="submit" class="crew-icon-btn" title="Tutup" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </form>
    </div>
    <div class="p-4 space-y-3">
        <div class="relative rounded-lg overflow-hidden border crew-border bg-black aspect-[4/3] flex items-center justify-center">
            <video id="kiosk-video" playsinline autoplay muted class="w-full h-full object-cover"></video>
            <img id="kiosk-preview" alt="Preview" class="hidden w-full h-full object-cover">
            <button type="button" id="kiosk-flip-cam" class="absolute top-2 right-2 crew-icon-btn" style="background: rgba(9,9,11,0.65); color: #FAFAFA;" title="Balik Kamera" aria-label="Balik Kamera">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </button>
        </div>
        <div id="kiosk-cam-err" class="hidden text-xs" style="color: var(--danger);"></div>
        <input id="kiosk-notes" type="text" class="crew-input" placeholder="Catatan / Alasan telat (opsional)">
        <div class="flex items-center gap-2">
            <button type="button" id="kiosk-snap" class="crew-btn-primary flex-1 py-2.5 text-sm">Ambil Foto</button>
            <button type="button" id="kiosk-retake" class="hidden crew-btn-ghost px-4 py-2.5 text-sm">Ulang</button>
            <button type="button" id="kiosk-save" class="hidden crew-btn-primary flex-1 py-2.5 text-sm">Simpan</button>
        </div>
    </div>
</dialog>

{{-- Bulk Standby / Cuaca Modal --}}
<dialog id="standby-dialog" class="crew-dialog" closedby="any" aria-labelledby="standby-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="standby-title" class="text-sm font-bold">Standby / Cuaca (SC)</h1>
        <form method="dialog">
            <button type="submit" class="crew-icon-btn" title="Tutup" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </form>
    </div>
    <form method="POST" action="{{ route('crew.kiosk.standby') }}" class="p-4 space-y-3">
        @csrf
        <input type="hidden" name="site_id" value="{{ $site?->id }}">
        <input type="hidden" name="photo_base64" id="standby-photo-input">

        <div class="flex items-center justify-between text-xs">
            <span class="crew-muted">Pilih Pekerja</span>
            <button type="button" onclick="document.querySelectorAll('.standby-cb').forEach(c => c.checked = true)" class="underline">Pilih Semua</button>
        </div>
        <div class="max-h-44 overflow-y-auto border crew-border rounded-lg divide-y crew-border" style="background: var(--bg);">
            @foreach($workers as $w)
            <label class="flex items-center gap-2.5 px-3 py-2 text-xs cursor-pointer">
                <input type="checkbox" name="user_ids[]" value="{{ $w->id }}" class="standby-cb">
                <span class="font-medium">{{ $w->name }}</span>
                <span class="crew-muted ml-auto">{{ $w->team_name ?: $w->employee_number }}</span>
            </label>
            @endforeach
        </div>

        <input name="notes" type="text" required class="crew-input" placeholder="Alasan (mis. Hujan deras / Menunggu material)">

        <div class="space-y-1.5">
            <div class="flex items-center justify-between text-xs">
                <span class="crew-muted">Foto Kondisi Site (Opsional)</span>
                <button type="button" id="btn-standby-cam" class="crew-icon-btn" title="Buka Kamera" aria-label="Buka Kamera">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                </button>
            </div>
            <video id="standby-video" playsinline autoplay muted class="hidden w-full rounded-lg bg-black aspect-[16/9] object-cover"></video>
            <img id="standby-img" alt="Bukti Cuaca" class="hidden w-full rounded-lg aspect-[16/9] object-cover">
            <button type="button" id="btn-standby-snap" class="hidden crew-btn-ghost w-full py-1.5 text-xs">Jepret Bukti</button>
        </div>

        <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Simpan</button>
    </form>
</dialog>
@endif
@endsection

@push('scripts')
@if($unlocked && $site)
<script>
document.addEventListener('DOMContentLoaded', () => {
    const SITE = {!! json_encode([
        'id' => $site->id,
        'site_code' => $site->site_code,
        'site_name' => $site->site_name,
        'timezone' => $site->timezone,
    ]) !!};
    let geo = { lat: null, lng: null, accuracy: null };
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition((p) => {
            geo = { lat: p.coords.latitude, lng: p.coords.longitude, accuracy: Math.round(p.coords.accuracy) };
        }, () => {}, { enableHighAccuracy: true, timeout: 10000 });
    }

    // Cache site workers to IndexedDB for offline kiosk usage
    if (navigator.onLine) {
        fetch('{{ route('crew.kiosk.workers', ['site_id' => $site->id]) }}')
            .then((r) => r.json())
            .then((d) => window.CrewQueue && window.CrewQueue.cacheWorkers(SITE.id, d))
            .catch(() => {});
    }

    // Filter workers
    const searchEl = document.getElementById('kiosk-search');
    const teamEl = document.getElementById('kiosk-team');
    function filterWorkers() {
        const q = (searchEl?.value || '').toLowerCase().trim();
        const t = (teamEl?.value || '').toLowerCase().trim();
        document.querySelectorAll('.kiosk-worker-item').forEach((el) => {
            const okQ = !q || el.dataset.name.includes(q);
            const okT = !t || el.dataset.team === t;
            el.classList.toggle('hidden', !(okQ && okT));
        });
    }
    searchEl?.addEventListener('input', filterWorkers);
    teamEl?.addEventListener('change', filterWorkers);

    // Kiosk per-worker capture
    const dlg = document.getElementById('kiosk-capture-dialog');
    const video = document.getElementById('kiosk-video');
    const preview = document.getElementById('kiosk-preview');
    const btnSnap = document.getElementById('kiosk-snap');
    const btnRetake = document.getElementById('kiosk-retake');
    const btnSave = document.getElementById('kiosk-save');
    const errEl = document.getElementById('kiosk-cam-err');

    let target = { id: null, name: '', nip: '', action: 'clock_in' };
    let facing = 'environment';
    let photoData = null;

    async function startKioskCam() {
        photoData = null;
        preview.classList.add('hidden');
        video.classList.remove('hidden');
        btnSnap.classList.remove('hidden');
        btnRetake.classList.add('hidden');
        btnSave.classList.add('hidden');
        errEl.classList.add('hidden');
        dlg.showModal();
        try {
            await window.CrewCamera.start(video, facing);
        } catch (err) {
            errEl.textContent = err.message;
            errEl.classList.remove('hidden');
            btnSnap.classList.add('hidden');
            btnSave.classList.remove('hidden');
        }
    }

    document.querySelectorAll('.kiosk-capture-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            target = {
                id: Number(btn.dataset.userId),
                name: btn.dataset.userName,
                nip: btn.dataset.userNip,
                action: btn.dataset.action,
            };
            document.getElementById('kiosk-cap-title').textContent = `${target.action === 'clock_in' ? 'Masuk' : 'Pulang'} · ${target.name}`;
            startKioskCam();
        });
    });

    dlg?.addEventListener('close', () => window.CrewCamera.stop());
    document.getElementById('kiosk-flip-cam')?.addEventListener('click', async () => {
        facing = facing === 'environment' ? 'user' : 'environment';
        try { await window.CrewCamera.start(video, facing); } catch {}
    });

    btnSnap?.addEventListener('click', () => {
        const stamp = new Date().toLocaleString('id-ID', { timeZone: SITE.timezone || 'Asia/Jakarta' });
        const { dataUrl } = window.CrewCamera.captureCompressed(video, [
            `${target.name} (${target.nip}) · Kiosk ${SITE.site_code}`,
            `${stamp} · ${geo.lat ? geo.lat.toFixed(5) + ',' + geo.lng.toFixed(5) : 'No GPS'}`,
        ]);
        photoData = dataUrl;
        preview.src = dataUrl;
        preview.classList.remove('hidden');
        video.classList.add('hidden');
        btnSnap.classList.add('hidden');
        btnRetake.classList.remove('hidden');
        btnSave.classList.remove('hidden');
        window.CrewCamera.stop();
    });

    btnRetake?.addEventListener('click', startKioskCam);

    btnSave?.addEventListener('click', async () => {
        btnSave.disabled = true;
        const note = document.getElementById('kiosk-notes').value.trim();
        const payload = {
            action: target.action,
            client_uuid: window.CrewGeo.genUuid(),
            user_id: target.id,
            site_id: SITE.id,
            lat: geo.lat,
            lng: geo.lng,
            gps_accuracy_m: geo.accuracy,
            photo_base64: photoData,
            captured_at_device: new Date().toISOString(),
            is_offline: !navigator.onLine,
            capture_mode: 'supervisor_kiosk',
            lateness_reason: note || null,
            notes: note || null,
        };
        try {
            if (!navigator.onLine) {
                await window.CrewQueue.add(payload);
                dlg.close();
                return;
            }
            const { httpOk, data } = await window.CrewQueue.sendOne(payload);
            if (httpOk && data.ok) {
                dlg.close();
                location.reload();
                return;
            }
            payload.is_offline = true;
            await window.CrewQueue.add(payload);
            dlg.close();
        } catch {
            payload.is_offline = true;
            await window.CrewQueue.add(payload);
            dlg.close();
        } finally {
            btnSave.disabled = false;
        }
    });

    // Standby camera helper
    const stVideo = document.getElementById('standby-video');
    const stImg = document.getElementById('standby-img');
    const stSnap = document.getElementById('btn-standby-snap');
    document.getElementById('btn-standby-cam')?.addEventListener('click', async () => {
        stVideo.classList.remove('hidden');
        stSnap.classList.remove('hidden');
        stImg.classList.add('hidden');
        try { await window.CrewCamera.start(stVideo, 'environment'); } catch {}
    });
    stSnap?.addEventListener('click', () => {
        const { dataUrl } = window.CrewCamera.captureCompressed(stVideo, [`Standby/Cuaca · ${SITE.site_code}`, new Date().toLocaleString('id-ID')]);
        document.getElementById('standby-photo-input').value = dataUrl;
        stImg.src = dataUrl;
        stImg.classList.remove('hidden');
        stVideo.classList.add('hidden');
        stSnap.classList.add('hidden');
        window.CrewCamera.stop();
    });
    document.getElementById('standby-dialog')?.addEventListener('close', () => window.CrewCamera.stop());
});
</script>
@endif
@endpush
