@extends('crew.layouts.app')
@section('title', 'Rekap Absensi')

@section('content')
@php
    $queryParams = request()->query();
    $isHr = auth('crew')->user()->isHrOrAbove();
@endphp

<div class="space-y-4">
    {{-- Header + Icon Action Toolbar --}}
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <h1 class="text-lg font-bold">Rekap Absensi</h1>
            <span class="text-xs crew-muted tabular-nums">{{ $recap['start_date'] }} – {{ $recap['end_date'] }}</span>
        </div>

        <div class="flex items-center gap-1">
            <button type="button" onclick="document.getElementById('xlsx-dialog').showModal()" class="crew-icon-btn" title="Export Excel 3-Sheet (.xlsx)" aria-label="Export Excel">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </button>
            <a href="{{ route('crew.recap.export.csv', $queryParams) }}" class="crew-icon-btn" title="Export CSV" aria-label="Export CSV">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            </a>
            <a href="{{ route('crew.recap.print', $queryParams) }}" target="_blank" class="crew-icon-btn" title="Cetak / PDF Berkop PT" aria-label="Cetak PDF">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            </a>
            @if($isHr)
            <button type="button" onclick="document.getElementById('lock-dialog').showModal()" class="crew-icon-btn" title="Kunci Periode (HR Lock)" aria-label="Kunci Periode">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path stroke-linecap="round" d="M7 11V7a5 5 0 0110 0v4"/></svg>
            </button>
            @endif
        </div>
    </div>

    {{-- Presets + Multi-Filter Card --}}
    <form method="GET" action="{{ route('crew.recap.index') }}" class="crew-card p-4 space-y-3">
        <input type="hidden" name="tab" value="{{ $tab }}">

        {{-- 1-Click Presets --}}
        <div class="flex flex-wrap items-center gap-1.5 text-xs">
            @php
                $presets = [
                    'today' => 'Hari Ini',
                    'this_week' => 'Minggu Ini',
                    'last_7_days' => '7 Hari',
                    'period_1_15' => '1–15',
                    'period_16_end' => '16–Akhir',
                    'cutoff_26_25' => 'Cut-Off 26–25',
                    'full_month' => 'Bulan Ini',
                ];
            @endphp
            @foreach($presets as $pk => $plbl)
                <a href="{{ route('crew.recap.index', array_merge(request()->except(['start_date', 'end_date']), ['preset' => $pk])) }}"
                   class="px-2.5 py-1 rounded-md border crew-border {{ ($filters['preset'] ?? '') === $pk ? 'font-semibold' : 'crew-muted' }}"
                   @if(($filters['preset'] ?? '') === $pk) style="background: var(--surface-hover); color: var(--text);" @endif>{{ $plbl }}</a>
            @endforeach
        </div>

        {{-- Custom Date & Filters --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2">
            <input type="date" name="start_date" value="{{ $recap['start_date'] }}" class="crew-input text-xs">
            <input type="date" name="end_date" value="{{ $recap['end_date'] }}" class="crew-input text-xs">

            <select name="site_ids[]" multiple size="1" class="crew-input text-xs" title="Site Proyek (Ctrl+Klik untuk multi-site)">
                <option value="">Semua Site</option>
                @foreach($sites as $s)
                    <option value="{{ $s->id }}" @selected(in_array($s->id, $filters['site_ids']))>{{ $s->site_code }} — {{ $s->site_name }}</option>
                @endforeach
            </select>

            <select name="island_region" class="crew-input text-xs">
                <option value="">Semua Wilayah</option>
                @foreach($regions as $rg)
                    <option value="{{ $rg }}" @selected($filters['island_region'] === $rg)>{{ $rg }}</option>
                @endforeach
            </select>

            <select name="worker_type" class="crew-input text-xs">
                <option value="">Semua Tipe</option>
                @foreach(['daily' => 'Harian', 'contract' => 'Kontrak', 'staff' => 'Staff', 'supervisor' => 'Mandor'] as $tk => $tl)
                    <option value="{{ $tk }}" @selected($filters['worker_type'] === $tk)>{{ $tl }}</option>
                @endforeach
            </select>

            <select name="status_filter" class="crew-input text-xs">
                <option value="">Semua Status</option>
                <option value="anomaly" @selected($filters['status_filter'] === 'anomaly')>Anomali</option>
                <option value="late" @selected($filters['status_filter'] === 'late')>Telat &gt;15m</option>
                <option value="overtime" @selected($filters['status_filter'] === 'overtime')>Lembur Sah</option>
                <option value="half_day" @selected($filters['status_filter'] === 'half_day')>0.5 Hari</option>
                <option value="standby_weather" @selected($filters['status_filter'] === 'standby_weather')>Standby (SC)</option>
                <option value="mobilization" @selected($filters['status_filter'] === 'mobilization')>Mobilisasi (MB)</option>
            </select>

            <div class="flex items-center gap-1">
                <input name="search" value="{{ $filters['search'] }}" class="crew-input text-xs" placeholder="Nama / NIP">
                <button type="submit" class="crew-btn-primary px-3 py-2 text-xs shrink-0">Filter</button>
            </div>
        </div>
    </form>

    {{-- 3 Mode Tabs --}}
    <div class="flex items-center gap-1 border-b crew-border pb-2 text-xs font-medium overflow-x-auto">
        @foreach(['summary' => 'Ringkasan', 'matrix' => 'Matriks Harian', 'logs' => 'Log Detail'] as $tk => $tl)
            <a href="{{ route('crew.recap.index', array_merge($queryParams, ['tab' => $tk])) }}"
               class="px-3 py-1.5 rounded-md whitespace-nowrap {{ $tab === $tk ? 'font-semibold' : 'crew-muted' }}"
               @if($tab === $tk) style="background: var(--surface-hover); color: var(--text);" @endif>{{ $tl }}</a>
        @endforeach
    </div>

    {{-- TAB 1: Ringkasan per Pekerja --}}
    @if($tab === 'summary')
    <div tabindex="0" role="region" aria-label="Ringkasan per Pekerja" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr>
                    <th>Pekerja</th>
                    <th>Site</th>
                    <th>H</th>
                    <th>0.5</th>
                    <th>Bobot</th>
                    <th>Jam</th>
                    <th>Lembur</th>
                    <th>Telat</th>
                    <th>SC</th>
                    <th>MB</th>
                    <th>I</th>
                    <th>S</th>
                    <th>A</th>
                    <th>Rincian Site</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recap['summary'] as $row)
                <tr>
                    <th class="sticky-col">
                        <div>{{ $row['user']->name }}</div>
                        <div class="text-[11px] crew-muted font-normal">{{ $row['user']->employee_number }} · {{ $row['user']->worker_type }}</div>
                    </th>
                    <td class="text-xs crew-muted">{{ $row['site_code'] }}</td>
                    <td class="tabular-nums">{{ $row['present_full'] }}</td>
                    <td class="tabular-nums">{{ $row['half_days'] }}</td>
                    <td class="tabular-nums font-bold">{{ number_format($row['day_value_total'], 2) }}</td>
                    <td class="tabular-nums">{{ number_format($row['work_hours_total'], 1) }}</td>
                    <td class="tabular-nums font-semibold" style="color: var(--info);">{{ number_format($row['approved_ot_total'], 1) }}</td>
                    <td class="tabular-nums">{{ $row['late_count'] > 0 ? $row['late_count'] . ' (' . $row['late_minutes_total'] . 'm)' : '-' }}</td>
                    <td class="tabular-nums">{{ $row['standby_count'] }}</td>
                    <td class="tabular-nums">{{ $row['mobilization_count'] }}</td>
                    <td class="tabular-nums">{{ $row['permission_count'] }}</td>
                    <td class="tabular-nums">{{ $row['sick_count'] }}</td>
                    <td class="tabular-nums">{{ $row['alpha_count'] }}</td>
                    <td class="text-[11px] crew-muted whitespace-nowrap">
                        @foreach($row['site_breakdown'] as $sc => $val)
                            <span class="mr-1.5">{{ $sc }}:{{ $val }}</span>
                        @endforeach
                    </td>
                </tr>
                @empty
                <tr><td colspan="14" class="text-center crew-muted py-8">Tidak ada data pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- TAB 2: Matriks Kalender --}}
    @elseif($tab === 'matrix')
    <div tabindex="0" role="region" aria-label="Matriks Kalender Harian" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr>
                    <th>Pekerja</th>
                    @foreach($recap['dates'] as $dt)
                        <th class="text-center px-1 tabular-nums text-[11px]" title="{{ $dt }}">{{ substr($dt, 8, 2) }}</th>
                    @endforeach
                    <th class="text-right">Bobot</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recap['matrix'] as $mRow)
                <tr>
                    <th class="sticky-col whitespace-nowrap">
                        <div>{{ $mRow['user']->name }}</div>
                        <div class="text-[11px] crew-muted font-normal">{{ $mRow['user']->employee_number }}</div>
                    </th>
                    @foreach($recap['dates'] as $dt)
                        @php
                            $cell = $mRow['cells'][$dt] ?? ['code' => '-'];
                            $c = $cell['code'];
                            $cls = $c === '0.5' ? 'mcell-05' : ($c === '-' ? 'mcell-off' : 'mcell-' . $c);
                        @endphp
                        <td class="text-center px-0.5">
                            <span class="mcell {{ $cls }}" title="{{ $dt }} {{ $cell['clock_in'] ?? '' }}-{{ $cell['clock_out'] ?? '' }}">{{ $c }}</span>
                        </td>
                    @endforeach
                    <td class="text-right font-bold tabular-nums">{{ number_format($mRow['day_value_total'], 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="{{ count($recap['dates']) + 2 }}" class="text-center crew-muted py-8">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- TAB 3: Log Detail & Audit Foto --}}
    @else
    <div tabindex="0" role="region" aria-label="Log Detail dan Audit Foto" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pekerja</th>
                    <th>Site</th>
                    <th>Masuk / Pulang</th>
                    <th>GPS (Jarak / Akurasi)</th>
                    <th>Mode</th>
                    <th>Status</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recap['logs'] as $log)
                <tr>
                    <th class="sticky-col tabular-nums">{{ $log->work_date->format('d/m/Y') }}</th>
                    <td class="font-medium">{{ $log->user?->name }}</td>
                    <td class="text-xs crew-muted">{{ $log->site?->site_code }}</td>
                    <td class="tabular-nums">{{ $log->clock_in_local ?? '-' }} – {{ $log->clock_out_local ?? '-' }}</td>
                    <td class="tabular-nums text-xs crew-muted">
                        {{ $log->clock_in_distance_m !== null ? $log->clock_in_distance_m . 'm' : '-' }}
                        / ±{{ $log->clock_in_accuracy_m ?? '-' }}m
                    </td>
                    <td class="text-xs crew-muted">{{ $log->capture_mode }}{{ $log->is_offline_capture ? ' · offline' : '' }}</td>
                    <td>
                        <div class="flex items-center gap-1.5">
                            <span class="dot {{ $log->verification_status === 'needs_review' ? 'dot-warn' : ($log->verification_status === 'rejected' ? 'dot-danger' : 'dot-ok') }}"></span>
                            <span class="font-semibold">{{ $log->matrix_code }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            @if($log->clock_in_photo_url)
                            <button type="button" onclick="window.CrewPhoto.open('{{ $log->clock_in_photo_url }}', 'Masuk · {{ $log->user?->name }} ({{ $log->work_date->format('d/m/Y') }})')" class="crew-icon-btn" title="Foto Masuk" aria-label="Foto Masuk">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </button>
                            @endif
                            @if($log->clock_out_photo_url)
                            <button type="button" onclick="window.CrewPhoto.open('{{ $log->clock_out_photo_url }}', 'Pulang · {{ $log->user?->name }} ({{ $log->work_date->format('d/m/Y') }})')" class="crew-icon-btn" title="Foto Pulang" aria-label="Foto Pulang">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center crew-muted py-8">Tidak ada log absensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    {{-- Active HR Period Locks Strip --}}
    @if($locks->isNotEmpty())
    <section class="crew-card p-4 space-y-2">
        <h2 class="text-xs font-semibold crew-muted uppercase tracking-wider">Riwayat Kunci Periode</h2>
        <div class="divide-y crew-border text-xs">
            @foreach($locks as $lk)
            <div class="py-2 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="dot {{ $lk->is_locked ? 'dot-danger' : 'dot-muted' }}"></span>
                    <span class="font-medium tabular-nums">{{ $lk->start_date->format('d/m/Y') }} – {{ $lk->end_date->format('d/m/Y') }}</span>
                    <span class="crew-muted">{{ $lk->site?->site_code ?? 'Semua Site' }}</span>
                    @if($lk->lock_note)<span class="crew-muted">· {{ $lk->lock_note }}</span>@endif
                </div>
                <div class="flex items-center gap-2">
                    <span class="crew-muted">{{ $lk->is_locked ? 'Terkunci' : 'Dibuka' }}</span>
                    @if($lk->is_locked && $isHr)
                    <form method="POST" action="{{ route('crew.recap.locks.unlock', $lk) }}" class="inline-flex items-center gap-1" onsubmit="const r=prompt('Alasan buka kunci periode (wajib):'); if(!r) return false; this.unlock_reason.value=r; return true;">
                        @csrf
                        <input type="hidden" name="unlock_reason" value="">
                        <button type="submit" class="crew-icon-btn" title="Buka Kunci (Unlock)" aria-label="Buka Kunci">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path stroke-linecap="round" d="M7 11V7a5 5 0 019.9-1"/></svg>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>

{{-- Excel Export Column Selector Modal --}}
<dialog id="xlsx-dialog" class="crew-dialog" closedby="any" aria-labelledby="xlsx-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="xlsx-title" class="text-sm font-bold">Export Excel 3-Sheet (.xlsx)</h1>
        <form method="dialog"><button type="submit" class="crew-icon-btn" aria-label="Tutup"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button></form>
    </div>
    <form method="GET" action="{{ route('crew.recap.export.xlsx') }}" class="p-4 space-y-3">
        @foreach($queryParams as $qk => $qv)
            @if(is_array($qv))
                @foreach($qv as $sub)<input type="hidden" name="{{ $qk }}[]" value="{{ $sub }}">@endforeach
            @else
                <input type="hidden" name="{{ $qk }}" value="{{ $qv }}">
            @endif
        @endforeach
        <div class="text-xs crew-muted">Kolom Sheet Ringkasan</div>
        <div class="grid grid-cols-2 gap-1.5 text-xs">
            @foreach(['nip'=>'NIP','name'=>'Nama','site'=>'Site Aktif','type'=>'Tipe','job'=>'Jabatan/Regu','h'=>'Hadir (H)','half'=>'0.5 Hari','day_val'=>'Bobot Hari','hours'=>'Jam Kerja','ot'=>'Lembur Sah','late'=>'Telat (>15m)','late_m'=>'Menit Telat','sc'=>'Standby (SC)','mb'=>'Mobilisasi (MB)','i'=>'Izin','s'=>'Sakit','a'=>'Alpha','split'=>'Rincian Site'] as $ck => $cl)
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="cols[]" value="{{ $ck }}" checked><span>{{ $cl }}</span></label>
            @endforeach
        </div>
        <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Unduh .xlsx</button>
    </form>
</dialog>

{{-- HR Period Lock Modal --}}
@if($isHr)
<dialog id="lock-dialog" class="crew-dialog" closedby="any" aria-labelledby="lock-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="lock-title" class="text-sm font-bold">Kunci Periode Rekap</h1>
        <form method="dialog"><button type="submit" class="crew-icon-btn" aria-label="Tutup"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button></form>
    </div>
    <form method="POST" action="{{ route('crew.recap.locks.store') }}" class="p-4 space-y-3">
        @csrf
        <div>
            <label class="block text-xs crew-muted mb-1">Cakupan Site</label>
            <select name="site_id" class="crew-input">
                <option value="">Semua Site (Global)</option>
                @foreach($sites as $s)<option value="{{ $s->id }}">{{ $s->site_code }} — {{ $s->site_name }}</option>@endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <div><label class="block text-xs crew-muted mb-1">Mulai</label><input type="date" name="start_date" value="{{ $recap['start_date'] }}" required class="crew-input"></div>
            <div><label class="block text-xs crew-muted mb-1">Selesai</label><input type="date" name="end_date" value="{{ $recap['end_date'] }}" required class="crew-input"></div>
        </div>
        <div><label class="block text-xs crew-muted mb-1">Catatan</label><input name="lock_note" class="crew-input" placeholder="Final Rekap Periode"></div>
        <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Kunci</button>
    </form>
</dialog>
@endif
@endsection
