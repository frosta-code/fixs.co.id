@extends('crew.layouts.app')
@section('title', 'Absensi')

@section('content')
@php
    $tz = $site?->timezone ?: 'Asia/Jakarta';
    $tzLabel = $site?->timezone_label ?: 'WIB';
    $hasIn = (bool) ($todayAttendance && $todayAttendance->clock_in_utc);
    $hasOut = (bool) ($todayAttendance && $todayAttendance->clock_out_utc);
    $nextAction = !$hasIn ? 'clock_in' : (!$hasOut ? 'clock_out' : 'done');
@endphp

<div class="max-w-lg mx-auto space-y-4">
    {{-- Offline Queue Banner (dynamic) --}}
    <div id="home-offline-bar" class="hidden crew-card px-4 py-2.5 flex items-center justify-between text-xs">
        <div class="flex items-center gap-2">
            <span class="dot dot-warn"></span>
            <span id="home-offline-text">Menunggu Sinyal: 0 data — Kapasitas lokal aman</span>
        </div>
        <button type="button" onclick="window.CrewQueue && window.CrewQueue.flush(true)" class="crew-icon-btn" title="Sinkronkan Sekarang" aria-label="Sinkronkan Sekarang">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        </button>
    </div>

    {{-- Main Single Focus Card --}}
    <section class="crew-card p-5 sm:p-6 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <div class="text-xs crew-muted">{{ $user->employee_number }} · {{ $user->job_title ?: ucfirst($user->role) }}</div>
                <h1 class="text-lg font-bold truncate">{{ $user->name }}</h1>
            </div>
            <div class="text-right shrink-0">
                <div id="live-clock" class="text-2xl font-bold tabular-nums tracking-tight">--:--:--</div>
                <div class="text-[11px] crew-muted">{{ $tzLabel }} · {{ $shift?->shift_name ?? 'Reguler' }}</div>
            </div>
        </div>

        {{-- Active Site + GPS Status --}}
        <div class="rounded-lg border crew-border p-3.5 space-y-2" style="background: var(--bg);">
            <div class="flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <div class="text-xs crew-muted">Site Aktif</div>
                    <div id="active-site-name" class="text-sm font-semibold truncate">
                        {{ $site ? $site->site_code . ' — ' . $site->site_name : 'Belum ditetapkan' }}
                    </div>
                </div>
                <button type="button" id="btn-refresh-gps" class="crew-icon-btn" title="Perbarui GPS" aria-label="Perbarui GPS">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v3m0 14v3m10-10h-3M5 12H2m15.364-6.364l-2.121 2.121M8.757 15.243l-2.121 2.121m10.728 0l-2.121-2.121M8.757 8.757L6.636 6.636"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            <div class="flex items-center justify-between text-xs pt-1 border-t crew-border">
                <div class="flex items-center gap-2">
                    <span id="gps-dot" class="dot dot-muted"></span>
                    <span id="gps-status-text" class="crew-muted">Mencari GPS...</span>
                </div>
                <span id="gps-acc-text" class="crew-muted tabular-nums"></span>
            </div>
            <div id="nearest-site-hint" class="hidden text-[11px] crew-muted pt-1"></div>
        </div>

        {{-- Today's Time Summary --}}
        <div class="grid grid-cols-2 gap-3 text-center">
            <div class="rounded-lg border crew-border py-2.5 px-3" style="background: var(--bg);">
                <div class="text-[11px] crew-muted">Masuk</div>
                <div id="today-in-val" class="text-lg font-bold tabular-nums">{{ $todayAttendance?->clock_in_local ?? '--:--' }}</div>
            </div>
            <div class="rounded-lg border crew-border py-2.5 px-3" style="background: var(--bg);">
                <div class="text-[11px] crew-muted">Pulang</div>
                <div id="today-out-val" class="text-lg font-bold tabular-nums">{{ $todayAttendance?->clock_out_local ?? '--:--' }}</div>
            </div>
        </div>

        {{-- Single Primary 2-Tap Action Button --}}
        @if($site)
            @if($nextAction === 'clock_in')
                <button id="btn-open-capture" type="button" data-action="clock_in" class="crew-btn-primary w-full py-3.5 text-base tracking-tight">
                    Masuk
                </button>
            @elseif($nextAction === 'clock_out')
                <button id="btn-open-capture" type="button" data-action="clock_out" class="crew-btn-primary w-full py-3.5 text-base tracking-tight">
                    Pulang
                </button>
            @else
                <div class="rounded-lg border crew-border py-3 text-center text-xs font-medium flex items-center justify-center gap-2" style="background: var(--bg);">
                    <span class="dot dot-ok"></span>
                    <span>Absensi hari ini selesai ({{ $todayAttendance->work_hours }} jam)</span>
                </div>
            @endif
        @else
            <div class="text-xs crew-muted text-center py-2">Hubungi HR untuk penugasan site aktif.</div>
        @endif

        <div id="home-feedback" class="hidden text-xs font-medium text-center py-2 rounded-lg border crew-border" style="background: var(--bg);"></div>
    </section>

    {{-- Recent 7 Days Strip --}}
    @if($recent->isNotEmpty())
    <section class="crew-card p-4 space-y-2.5">
        <div class="flex items-center justify-between">
            <h2 class="text-xs font-semibold crew-muted uppercase tracking-wider">7 Hari Terakhir</h2>
            <a href="{{ route('crew.history') }}" class="crew-icon-btn" title="Semua Riwayat" aria-label="Semua Riwayat">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="divide-y crew-border">
            @foreach($recent as $item)
            <div class="py-2 flex items-center justify-between text-xs gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    @php
                        $dotClass = match($item->verification_status) {
                            'needs_review' => 'dot-warn',
                            'rejected' => 'dot-danger',
                            default => $item->day_status === 'standby_weather' || $item->day_status === 'mobilization' ? 'dot-info' : 'dot-ok',
                        };
                    @endphp
                    <span class="dot {{ $dotClass }}" title="{{ $item->verification_status }}"></span>
                    <span class="font-medium tabular-nums">{{ $item->work_date->format('d/m') }}</span>
                    <span class="crew-muted truncate">{{ $item->site?->site_code }}</span>
                </div>
                <div class="flex items-center gap-3 shrink-0 tabular-nums">
                    <span>{{ $item->clock_in_local ?? '--:--' }} – {{ $item->clock_out_local ?? '--:--' }}</span>
                    <span class="font-semibold">{{ $item->matrix_code }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>

{{-- Live Selfie Capture Modal (<dialog>) --}}
<dialog id="capture-dialog" class="crew-dialog" aria-labelledby="capture-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="capture-title" class="text-sm font-bold">Ambil Foto Live</h1>
        <form method="dialog">
            <button type="submit" id="btn-close-capture" class="crew-icon-btn" title="Tutup" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </form>
    </div>
    <div class="p-4 space-y-3">
        <div class="relative rounded-lg overflow-hidden border crew-border bg-black aspect-[4/3] flex items-center justify-center">
            <video id="capture-video" playsinline autoplay muted class="w-full h-full object-cover"></video>
            <img id="capture-preview" alt="Preview" class="hidden w-full h-full object-cover">
            <button type="button" id="btn-flip-cam" class="absolute top-2 right-2 crew-icon-btn" style="background: rgba(9,9,11,0.65); color: #FAFAFA;" title="Balik Kamera" aria-label="Balik Kamera">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </button>
        </div>

        <div id="capture-cam-error" class="hidden text-xs py-2 px-3 rounded-lg border crew-border" style="color: var(--danger);"></div>

        <div id="capture-reason-wrap" class="hidden space-y-1">
            <label id="capture-reason-label" for="capture-reason" class="block text-xs font-medium crew-muted">Alasan</label>
            <input id="capture-reason" type="text" class="crew-input" placeholder="Tulis alasan singkat...">
        </div>

        <div id="capture-size-info" class="text-[11px] crew-muted tabular-nums flex items-center justify-between">
            <span id="capture-gps-summary">GPS: -</span>
            <span id="capture-kb"></span>
        </div>

        <div class="flex items-center gap-2 pt-1">
            <button type="button" id="btn-snap" class="crew-btn-primary flex-1 py-2.5 text-sm">Ambil Foto</button>
            <button type="button" id="btn-retake" class="hidden crew-btn-ghost px-4 py-2.5 text-sm">Ulang</button>
            <button type="button" id="btn-submit-attendance" class="hidden crew-btn-primary flex-1 py-2.5 text-sm">Simpan</button>
        </div>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const SITE = {!! json_encode($site ? [
        'id' => $site->id,
        'site_code' => $site->site_code,
        'site_name' => $site->site_name,
        'latitude' => $site->latitude,
        'longitude' => $site->longitude,
        'radius_meters' => $site->radius_meters,
        'timezone' => $site->timezone,
    ] : null) !!};
    const SITES = {!! json_encode($activeSites) !!};
    const USER = {!! json_encode(['id' => $user->id, 'name' => $user->name, 'nip' => $user->employee_number]) !!};
    const SHIFT = {!! json_encode($shift ? ['start_time' => $shift->start_time, 'grace_minutes' => $shift->grace_minutes] : null) !!};

    let currentSite = SITE;
    let geoState = { lat: null, lng: null, accuracy: null, distance: null, outOfFence: false };
    let capturedDataUrl = null;
    let currentAction = 'clock_in';
    let facing = 'user';

    // 1. Live Local Site Clock
    function tickClock() {
        const tz = currentSite?.timezone || 'Asia/Jakarta';
        const el = document.getElementById('live-clock');
        if (!el) return;
        try {
            el.textContent = new Intl.DateTimeFormat('id-ID', {
                timeZone: tz, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
            }).format(new Date()).replace(/\./g, ':');
        } catch {
            el.textContent = new Date().toTimeString().slice(0, 8);
        }
    }
    tickClock();
    setInterval(tickClock, 1000);

    // 2. GPS Watcher + Nearest Site Auto-Detect
    function updateGeoUI() {
        const dot = document.getElementById('gps-dot');
        const txt = document.getElementById('gps-status-text');
        const acc = document.getElementById('gps-acc-text');
        const hint = document.getElementById('nearest-site-hint');
        if (!dot || !txt) return;

        if (geoState.lat === null) {
            dot.className = 'dot dot-warn';
            txt.textContent = 'GPS belum terkunci';
            return;
        }

        acc.textContent = `±${geoState.accuracy ?? '?'} m`;
        if (currentSite) {
            geoState.distance = window.CrewGeo.distanceMeters(geoState.lat, geoState.lng, currentSite.latitude, currentSite.longitude);
            geoState.outOfFence = geoState.distance > currentSite.radius_meters;
            if (geoState.outOfFence) {
                dot.className = 'dot dot-danger';
                txt.textContent = `Luar Radius (${geoState.distance} m / ${currentSite.radius_meters} m)`;
            } else if ((geoState.accuracy || 0) > 150) {
                dot.className = 'dot dot-warn';
                txt.textContent = `Dalam Radius (${geoState.distance} m · Akurasi rendah)`;
            } else {
                dot.className = 'dot dot-ok';
                txt.textContent = `Dalam Radius (${geoState.distance} m)`;
            }
        }

        // Check if another active site is much closer
        if (SITES.length > 1) {
            let best = null;
            for (const s of SITES) {
                const d = window.CrewGeo.distanceMeters(geoState.lat, geoState.lng, s.latitude, s.longitude);
                if (!best || d < best.d) best = { site: s, d };
            }
            if (best && currentSite && best.site.id !== currentSite.id && best.d <= best.site.radius_meters) {
                hint.classList.remove('hidden');
                hint.textContent = `Site terdekat: ${best.site.site_code} (${best.d} m)`;
            } else {
                hint.classList.add('hidden');
            }
        }
    }

    function requestGps() {
        if (!navigator.geolocation) {
            document.getElementById('gps-status-text').textContent = 'Geolocation tidak tersedia';
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                geoState.lat = pos.coords.latitude;
                geoState.lng = pos.coords.longitude;
                geoState.accuracy = Math.round(pos.coords.accuracy);
                updateGeoUI();
            },
            () => {
                document.getElementById('gps-dot').className = 'dot dot-warn';
                document.getElementById('gps-status-text').textContent = 'Izin GPS ditolak / lemah';
            },
            { enableHighAccuracy: true, timeout: 12000, maximumAge: 10000 }
        );
    }
    requestGps();
    document.getElementById('btn-refresh-gps')?.addEventListener('click', requestGps);

    // 3. Offline Queue bar
    async function refreshQueueBar() {
        if (!window.CrewQueue) return;
        const items = await window.CrewQueue.all().catch(() => []);
        const bar = document.getElementById('home-offline-bar');
        const txt = document.getElementById('home-offline-text');
        if (!bar || !txt) return;
        if (items.length > 0) {
            bar.classList.remove('hidden');
            txt.textContent = `Menunggu Sinyal: ${items.length} data — Kapasitas lokal aman`;
        } else {
            bar.classList.add('hidden');
        }
    }
    refreshQueueBar();
    window.addEventListener('crew:synced', () => {
        refreshQueueBar();
        location.reload();
    });

    // 4. Camera Capture Dialog
    const dlg = document.getElementById('capture-dialog');
    const video = document.getElementById('capture-video');
    const preview = document.getElementById('capture-preview');
    const btnSnap = document.getElementById('btn-snap');
    const btnRetake = document.getElementById('btn-retake');
    const btnSubmit = document.getElementById('btn-submit-attendance');
    const camErr = document.getElementById('capture-cam-error');
    const reasonWrap = document.getElementById('capture-reason-wrap');
    const reasonInput = document.getElementById('capture-reason');
    const reasonLabel = document.getElementById('capture-reason-label');

    function isLateOverGrace() {
        if (currentAction !== 'clock_in' || !SHIFT) return false;
        const tz = currentSite?.timezone || 'Asia/Jakarta';
        const nowStr = new Intl.DateTimeFormat('en-GB', { timeZone: tz, hour: '2-digit', minute: '2-digit', hour12: false }).format(new Date());
        const [nh, nm] = nowStr.split(':').map(Number);
        const [sh, sm] = SHIFT.start_time.split(':').map(Number);
        return (nh * 60 + nm) - (sh * 60 + sm) > (SHIFT.grace_minutes || 15);
    }

    async function openCamera() {
        capturedDataUrl = null;
        preview.classList.add('hidden');
        video.classList.remove('hidden');
        btnSnap.classList.remove('hidden');
        btnRetake.classList.add('hidden');
        btnSubmit.classList.add('hidden');
        camErr.classList.add('hidden');
        document.getElementById('capture-kb').textContent = '';

        const late = isLateOverGrace();
        if (late || geoState.outOfFence) {
            reasonWrap.classList.remove('hidden');
            reasonLabel.textContent = late && geoState.outOfFence
                ? 'Alasan Telat >15m & Luar Radius (Wajib)'
                : (late ? 'Alasan Telat >15m (Wajib)' : 'Alasan Luar Radius (Wajib)');
        } else {
            reasonWrap.classList.add('hidden');
        }

        document.getElementById('capture-gps-summary').textContent = geoState.lat !== null
            ? `GPS: ${geoState.lat.toFixed(5)}, ${geoState.lng.toFixed(5)} (±${geoState.accuracy}m)`
            : 'GPS: Tidak terkunci';

        dlg.showModal();
        try {
            await window.CrewCamera.start(video, facing);
        } catch (err) {
            camErr.textContent = err.message + ' — Anda tetap dapat menyimpan tanpa kamera saat pengujian.';
            camErr.classList.remove('hidden');
            btnSnap.classList.add('hidden');
            btnSubmit.classList.remove('hidden');
        }
    }

    document.getElementById('btn-open-capture')?.addEventListener('click', (e) => {
        currentAction = e.currentTarget.dataset.action || 'clock_in';
        document.getElementById('capture-title').textContent = currentAction === 'clock_in' ? 'Absen Masuk' : 'Absen Pulang';
        openCamera();
    });

    dlg?.addEventListener('close', () => window.CrewCamera.stop());

    document.getElementById('btn-flip-cam')?.addEventListener('click', async () => {
        facing = facing === 'user' ? 'environment' : 'user';
        try { await window.CrewCamera.start(video, facing); } catch {}
    });

    btnSnap?.addEventListener('click', () => {
        const tz = currentSite?.timezone || 'Asia/Jakarta';
        const stamp = new Intl.DateTimeFormat('id-ID', {
            timeZone: tz, year: 'numeric', month: '2-digit', day: '2-digit',
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        }).format(new Date());
        const coord = geoState.lat !== null ? `${geoState.lat.toFixed(5)}, ${geoState.lng.toFixed(5)}` : 'No GPS';
        const { dataUrl, sizeKb } = window.CrewCamera.captureCompressed(video, [
            `${USER.name} (${USER.nip}) · ${currentSite?.site_code || '-'}`,
            `${stamp} · ${coord}`,
        ]);
        capturedDataUrl = dataUrl;
        preview.src = dataUrl;
        preview.classList.remove('hidden');
        video.classList.add('hidden');
        btnSnap.classList.add('hidden');
        btnRetake.classList.remove('hidden');
        btnSubmit.classList.remove('hidden');
        document.getElementById('capture-kb').textContent = `${sizeKb} KB`;
        window.CrewCamera.stop();
    });

    btnRetake?.addEventListener('click', openCamera);

    btnSubmit?.addEventListener('click', async () => {
        const late = isLateOverGrace();
        const reason = reasonInput.value.trim();
        if ((late || geoState.outOfFence) && !reason) {
            reasonInput.focus();
            camErr.textContent = 'Harap isi alasan singkat terlebih dahulu.';
            camErr.classList.remove('hidden');
            return;
        }

        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';

        const payload = {
            action: currentAction,
            client_uuid: window.CrewGeo.genUuid(),
            user_id: USER.id,
            site_id: currentSite?.id,
            lat: geoState.lat,
            lng: geoState.lng,
            gps_accuracy_m: geoState.accuracy,
            photo_base64: capturedDataUrl,
            captured_at_device: new Date().toISOString(),
            is_offline: !navigator.onLine,
            capture_mode: 'self_mobile',
            lateness_reason: late ? reason : null,
            out_of_geofence_reason: geoState.outOfFence ? reason : null,
        };

        const fb = document.getElementById('home-feedback');

        try {
            if (!navigator.onLine) {
                await window.CrewQueue.add(payload);
                dlg.close();
                fb.classList.remove('hidden');
                fb.textContent = 'Tersimpan offline di perangkat. Akan terkirim otomatis saat sinyal kembali.';
                await refreshQueueBar();
                return;
            }

            const { httpOk, data } = await window.CrewQueue.sendOne(payload);
            if (httpOk && data.ok) {
                dlg.close();
                location.reload();
                return;
            }

            if (data?.code === 'period_locked') {
                camErr.textContent = data.message;
                camErr.classList.remove('hidden');
            } else {
                // Network glitch or server error -> queue safely offline
                payload.is_offline = true;
                await window.CrewQueue.add(payload);
                dlg.close();
                fb.classList.remove('hidden');
                fb.textContent = 'Sinyal tidak stabil — data diamankan di antrean offline.';
                await refreshQueueBar();
            }
        } catch {
            payload.is_offline = true;
            await window.CrewQueue.add(payload);
            dlg.close();
            fb.classList.remove('hidden');
            fb.textContent = 'Tersimpan di antrean offline.';
            await refreshQueueBar();
        } finally {
            btnSubmit.disabled = false;
            btnSubmit.textContent = 'Simpan';
        }
    });
});
</script>
@endpush
