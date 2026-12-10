@extends('crew.layouts.app')
@section('title', 'Master Site')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between gap-2">
        <h1 class="text-lg font-bold">Site Proyek</h1>
        <button type="button" onclick="openSiteModal()" class="crew-btn-primary px-3.5 py-1.5 text-xs">Tambah</button>
    </div>

    <div tabindex="0" role="region" aria-label="Daftar Site Proyek" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Site</th>
                    <th>Wilayah</th>
                    <th>TZ</th>
                    <th>Radius</th>
                    <th>Pekerja</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sites as $site)
                <tr>
                    <th class="sticky-col font-mono text-xs">{{ $site->site_code }}</th>
                    <td class="font-medium">{{ $site->site_name }}</td>
                    <td class="crew-muted">{{ $site->island_region }}</td>
                    <td>{{ $site->timezone_label }}</td>
                    <td class="tabular-nums">{{ $site->radius_meters }} m</td>
                    <td class="tabular-nums">{{ $site->active_workers_count }}</td>
                    <td>
                        <span class="dot {{ $site->status === 'active' ? 'dot-ok' : ($site->status === 'mobilization' ? 'dot-info' : 'dot-muted') }}" title="{{ $site->status }}"></span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="openSiteModal({{ \Illuminate\Support\Js::from($site) }})" class="crew-icon-btn" title="Edit" aria-label="Edit">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <form method="POST" action="{{ route('crew.sites.destroy', $site) }}" onsubmit="return confirm('Hapus site ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="crew-icon-btn" title="Hapus" aria-label="Hapus">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center crew-muted py-8">Belum ada site.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Site Form + Interactive Leaflet Map Modal --}}
<dialog id="site-dialog" class="crew-dialog crew-dialog-lg" closedby="any" aria-labelledby="site-modal-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="site-modal-title" class="text-sm font-bold">Site Proyek</h1>
        <form method="dialog">
            <button type="submit" class="crew-icon-btn" title="Tutup" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </form>
    </div>
    <form id="site-form" method="POST" action="{{ route('crew.sites.store') }}" class="p-4 space-y-3">
        @csrf
        <input type="hidden" name="_method" id="site-method" value="POST">

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            <div>
                <label class="block text-xs crew-muted mb-1">Kode Site</label>
                <input id="sf-code" name="site_code" required class="crew-input" placeholder="KLT-01">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs crew-muted mb-1">Nama Site</label>
                <input id="sf-name" name="site_name" required class="crew-input" placeholder="Proyek Balikpapan">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            <div>
                <label class="block text-xs crew-muted mb-1">Pulau / Provinsi</label>
                <input id="sf-region" name="island_region" required class="crew-input" placeholder="Kalimantan Timur">
            </div>
            <div>
                <label class="block text-xs crew-muted mb-1">Zona Waktu</label>
                <select id="sf-tz" name="timezone" class="crew-input">
                    <option value="Asia/Jakarta">WIB (Asia/Jakarta)</option>
                    <option value="Asia/Makassar">WITA (Asia/Makassar)</option>
                    <option value="Asia/Jayapura">WIT (Asia/Jayapura)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs crew-muted mb-1">Status</label>
                <select id="sf-status" name="status" class="crew-input">
                    <option value="active">Active</option>
                    <option value="mobilization">Mobilization</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
        </div>

        {{-- Interactive Leaflet Geofence Map --}}
        <div id="site-map" class="h-56 w-full rounded-lg border crew-border z-0"></div>

        <div class="grid grid-cols-3 gap-2.5">
            <div>
                <label class="block text-xs crew-muted mb-1">Latitude</label>
                <input id="sf-lat" name="latitude" type="number" step="0.0000001" required class="crew-input tabular-nums" value="-1.265386">
            </div>
            <div>
                <label class="block text-xs crew-muted mb-1">Longitude</label>
                <input id="sf-lng" name="longitude" type="number" step="0.0000001" required class="crew-input tabular-nums" value="116.831200">
            </div>
            <div>
                <label class="block text-xs crew-muted mb-1">Radius (m)</label>
                <input id="sf-radius" name="radius_meters" type="number" min="50" max="5000" required class="crew-input tabular-nums" value="250">
            </div>
        </div>

        <div>
            <label class="block text-xs crew-muted mb-1">Alamat</label>
            <input id="sf-address" name="address" class="crew-input">
        </div>

        <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Simpan</button>
    </form>
</dialog>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
let map = null, marker = null, circle = null;

function syncMap(lat, lng, radius) {
    if (!window.L) return;
    if (!map) {
        map = L.map('site-map').setView([lat, lng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
        marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        circle = L.circle([lat, lng], { radius: radius, color: '#18181B', fillOpacity: 0.15 }).addTo(map);

        map.on('click', (e) => updateCoords(e.latlng.lat, e.latlng.lng));
        marker.on('dragend', () => {
            const p = marker.getLatLng();
            updateCoords(p.lat, p.lng);
        });
    } else {
        map.setView([lat, lng], 14);
        marker.setLatLng([lat, lng]);
        circle.setLatLng([lat, lng]).setRadius(radius);
    }
    setTimeout(() => map.invalidateSize(), 150);
}

function updateCoords(lat, lng) {
    document.getElementById('sf-lat').value = Number(lat).toFixed(6);
    document.getElementById('sf-lng').value = Number(lng).toFixed(6);
    const r = Number(document.getElementById('sf-radius').value) || 250;
    if (marker) marker.setLatLng([lat, lng]);
    if (circle) circle.setLatLng([lat, lng]).setRadius(r);
}

document.getElementById('sf-radius')?.addEventListener('input', (e) => {
    if (circle) circle.setRadius(Number(e.target.value) || 250);
});

window.openSiteModal = function (site = null) {
    const dlg = document.getElementById('site-dialog');
    const form = document.getElementById('site-form');
    const method = document.getElementById('site-method');

    if (site) {
        form.action = `{{ url('/crew-site/sites') }}/${site.id}`;
        method.value = 'PUT';
        document.getElementById('site-modal-title').textContent = 'Edit Site';
        document.getElementById('sf-code').value = site.site_code;
        document.getElementById('sf-name').value = site.site_name;
        document.getElementById('sf-region').value = site.island_region;
        document.getElementById('sf-tz').value = site.timezone;
        document.getElementById('sf-status').value = site.status;
        document.getElementById('sf-lat').value = site.latitude;
        document.getElementById('sf-lng').value = site.longitude;
        document.getElementById('sf-radius').value = site.radius_meters;
        document.getElementById('sf-address').value = site.address || '';
    } else {
        form.action = `{{ route('crew.sites.store') }}`;
        method.value = 'POST';
        document.getElementById('site-modal-title').textContent = 'Tambah Site';
        form.reset();
        document.getElementById('sf-lat').value = '-6.208763';
        document.getElementById('sf-lng').value = '106.845599';
        document.getElementById('sf-radius').value = '250';
    }

    dlg.showModal();
    const lat = Number(document.getElementById('sf-lat').value);
    const lng = Number(document.getElementById('sf-lng').value);
    const rad = Number(document.getElementById('sf-radius').value) || 250;
    setTimeout(() => syncMap(lat, lng, rad), 80);
};
</script>
@endpush
