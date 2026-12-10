@extends('crew.layouts.app')
@section('title', 'Dashboard Eksekutif')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <h1 class="text-lg font-bold">Eksekutif</h1>
            <span class="text-xs crew-muted tabular-nums">{{ $today }}</span>
        </div>
        <a href="{{ route('crew.recap.index') }}" class="crew-icon-btn" title="Buka Rekap Absensi" aria-label="Buka Rekap Absensi">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </a>
    </div>

    {{-- Top KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
        <div class="crew-card p-4">
            <div class="text-xs crew-muted">Site Aktif</div>
            <div class="text-2xl font-bold tabular-nums mt-1">{{ $kpi['active_sites'] }}</div>
        </div>
        <div class="crew-card p-4">
            <div class="text-xs crew-muted">Total Pekerja</div>
            <div class="text-2xl font-bold tabular-nums mt-1">{{ $kpi['active_workers'] }}</div>
        </div>
        <div class="crew-card p-4">
            <div class="text-xs crew-muted">Hadir Hari Ini</div>
            <div class="text-2xl font-bold tabular-nums mt-1" style="color: var(--ok);">{{ $kpi['present_today'] }}</div>
        </div>
        <div class="crew-card p-4">
            <div class="text-xs crew-muted">Anomali Terbuka</div>
            <div class="text-2xl font-bold tabular-nums mt-1" style="color: var(--warn);">{{ $kpi['anomalies_open'] }}</div>
        </div>
        <div class="crew-card p-4 col-span-2 lg:col-span-1">
            <div class="text-xs crew-muted">Lembur Sah (Bln)</div>
            <div class="text-2xl font-bold tabular-nums mt-1">{{ $kpi['approved_ot_month'] }}<span class="text-xs font-normal crew-muted ml-1">jam</span></div>
        </div>
    </div>

    {{-- 7-Day Trend Bar --}}
    <section class="crew-card p-4 space-y-3">
        <h2 class="text-xs font-semibold crew-muted uppercase tracking-wider">Tren 7 Hari</h2>
        <div class="grid grid-cols-7 gap-2 items-end h-28 pt-2">
            @php $maxP = max(1, collect($trend)->max('present')); @endphp
            @foreach($trend as $t)
                @php $pct = round(($t['present'] / $maxP) * 100); @endphp
                <div class="flex flex-col items-center gap-1 h-full justify-end">
                    <div class="text-[11px] font-semibold tabular-nums">{{ $t['present'] }}</div>
                    <div class="w-full max-w-[2rem] rounded-t" style="height: {{ max(6, $pct) }}%; background: var(--btn-bg);"></div>
                    <div class="text-[10px] crew-muted tabular-nums">{{ $t['date'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Manpower per Site / Island --}}
    <div tabindex="0" role="region" aria-label="Manpower per Site" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr>
                    <th>Site</th>
                    <th>Wilayah</th>
                    <th>TZ</th>
                    <th>Total</th>
                    <th>Hadir</th>
                    <th>SC</th>
                    <th>MB</th>
                    <th>Anomali</th>
                    <th>Tingkat Hadir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siteStats as $st)
                <tr>
                    <th class="sticky-col">
                        <div>{{ $st['site']->site_name }}</div>
                        <div class="text-[11px] crew-muted font-normal font-mono">{{ $st['site']->site_code }}</div>
                    </th>
                    <td class="crew-muted">{{ $st['site']->island_region }}</td>
                    <td>{{ $st['site']->timezone_label }}</td>
                    <td class="tabular-nums">{{ $st['total_workers'] }}</td>
                    <td class="tabular-nums font-semibold" style="color: var(--ok);">{{ $st['present'] }}</td>
                    <td class="tabular-nums">{{ $st['standby'] }}</td>
                    <td class="tabular-nums">{{ $st['mobilization'] }}</td>
                    <td class="tabular-nums" style="color: {{ $st['anomalies'] > 0 ? 'var(--warn)' : 'var(--muted)' }};">{{ $st['anomalies'] }}</td>
                    <td class="tabular-nums font-bold">{{ $st['rate'] }}%</td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center crew-muted py-8">Belum ada site.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
