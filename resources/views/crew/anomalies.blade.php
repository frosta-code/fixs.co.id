@extends('crew.layouts.app')
@section('title', 'Radar Anomali')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h1 class="text-lg font-bold">Radar Anomali</h1>
        <form method="GET" action="{{ route('crew.anomalies.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <select name="site_id" class="crew-input py-1.5 text-xs w-auto" onchange="this.form.submit()">
                <option value="">Semua Site</option>
                @foreach($sites as $s)
                    <option value="{{ $s->id }}" @selected($siteId == $s->id)>{{ $s->site_code }} — {{ $s->site_name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Tabs --}}
    <div class="flex items-center gap-1 border-b crew-border pb-2 text-xs font-medium overflow-x-auto">
        @php
            $tabs = [
                'anomalies' => ['label' => 'Anomali', 'count' => $anomalies->count()],
                'missing' => ['label' => 'Lupa Pulang', 'count' => $missingClockOuts->count()],
                'overtime' => ['label' => 'Verifikasi Lembur', 'count' => $pendingOvertime->count()],
                'halfday' => ['label' => '0.5 Hari', 'count' => $halfDays->count()],
            ];
        @endphp
        @foreach($tabs as $tk => $tv)
            <a href="{{ route('crew.anomalies.index', ['tab' => $tk, 'site_id' => $siteId]) }}"
               class="px-3 py-1.5 rounded-md whitespace-nowrap flex items-center gap-1.5 {{ $tab === $tk ? 'font-semibold' : 'crew-muted' }}"
               @if($tab === $tk) style="background: var(--surface-hover); color: var(--text);" @endif>
                <span>{{ $tv['label'] }}</span>
                <span class="tabular-nums opacity-70">({{ $tv['count'] }})</span>
            </a>
        @endforeach
    </div>

    @if($tab === 'anomalies')
    <div tabindex="0" role="region" aria-label="Anomali Absensi" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pekerja</th>
                    <th>Site</th>
                    <th>Masuk</th>
                    <th>Indikasi</th>
                    <th>Alasan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anomalies as $att)
                <tr>
                    <th class="sticky-col tabular-nums">{{ $att->work_date->format('d/m') }}</th>
                    <td class="font-medium">{{ $att->user?->name }}</td>
                    <td class="text-xs crew-muted">{{ $att->site?->site_code }}</td>
                    <td class="tabular-nums">{{ $att->clock_in_local ?? '-' }}</td>
                    <td class="text-xs">
                        @if($att->lateness_minutes > 15)<span class="mr-2" style="color: var(--danger);">Telat {{ $att->lateness_minutes }}m</span>@endif
                        @foreach((array) $att->anomaly_flags as $flag)
                            <span class="mr-2 crew-muted">{{ str_replace('_', ' ', $flag) }}</span>
                        @endforeach
                    </td>
                    <td class="text-xs crew-muted max-w-xs truncate" title="{{ $att->lateness_reason ?: $att->out_of_geofence_reason }}">{{ $att->lateness_reason ?: ($att->out_of_geofence_reason ?: '-') }}</td>
                    <td>
                        <div class="flex items-center gap-0.5">
                            @if($att->clock_in_photo_url)
                            <button type="button" onclick="window.CrewPhoto.open('{{ $att->clock_in_photo_url }}', '{{ $att->user?->name }}')" class="crew-icon-btn" title="Foto" aria-label="Foto">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </button>
                            @endif

                            <form method="POST" action="{{ route('crew.anomalies.resolve', $att) }}">
                                @csrf
                                <input type="hidden" name="decision" value="{{ $att->lateness_status === 'pending_review' ? 'waive_late' : 'approve' }}">
                                <button type="submit" class="crew-icon-btn" title="Setujui / Dispensasi" aria-label="Setujui">
                                    <svg class="w-4 h-4" style="color: var(--ok);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </button>
                            </form>

                            @if($att->lateness_status === 'pending_review')
                            <form method="POST" action="{{ route('crew.anomalies.resolve', $att) }}">
                                @csrf
                                <input type="hidden" name="decision" value="penalize_late">
                                <button type="submit" class="crew-icon-btn" title="Tetapkan Penalti Telat" aria-label="Penalti Telat">
                                    <svg class="w-4 h-4" style="color: var(--warn);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </button>
                            </form>
                            @endif

                            <form method="POST" action="{{ route('crew.anomalies.resolve', $att) }}">
                                @csrf
                                <input type="hidden" name="decision" value="reject">
                                <button type="submit" class="crew-icon-btn" title="Tolak (Alpha)" aria-label="Tolak">
                                    <svg class="w-4 h-4" style="color: var(--danger);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center crew-muted py-8">Tidak ada anomali terbuka.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @elseif($tab === 'missing')
    <div tabindex="0" role="region" aria-label="Lupa Clock-Out" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr><th>Tanggal</th><th>Pekerja</th><th>Site</th><th>Masuk</th><th>Koreksi Pulang</th></tr>
            </thead>
            <tbody>
                @forelse($missingClockOuts as $att)
                <tr>
                    <th class="sticky-col tabular-nums">{{ $att->work_date->format('d/m/Y') }}</th>
                    <td class="font-medium">{{ $att->user?->name }}</td>
                    <td class="text-xs crew-muted">{{ $att->site?->site_code }}</td>
                    <td class="tabular-nums">{{ $att->clock_in_local }}</td>
                    <td>
                        <form method="POST" action="{{ route('crew.anomalies.clock-out-fix', $att) }}" class="flex items-center gap-1.5">
                            @csrf
                            <input type="time" name="clock_out_time" value="{{ substr($att->shift?->end_time ?? '17:00', 0, 5) }}" required class="crew-input py-1 w-28 text-xs">
                            <input type="text" name="notes" placeholder="Catatan" class="crew-input py-1 w-36 text-xs">
                            <button type="submit" class="crew-icon-btn" title="Simpan Jam Pulang" aria-label="Simpan Jam Pulang">
                                <svg class="w-4 h-4" style="color: var(--ok);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center crew-muted py-8">Tidak ada shift terbuka &gt;16 jam.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @elseif($tab === 'overtime')
    <div tabindex="0" role="region" aria-label="Verifikasi Lembur" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr><th>Tanggal</th><th>Pekerja</th><th>Site</th><th>Masuk–Pulang</th><th>Kandidat</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($pendingOvertime as $att)
                <tr>
                    <th class="sticky-col tabular-nums">{{ $att->work_date->format('d/m/Y') }}</th>
                    <td class="font-medium">{{ $att->user?->name }}</td>
                    <td class="text-xs crew-muted">{{ $att->site?->site_code }}</td>
                    <td class="tabular-nums">{{ $att->clock_in_local }}–{{ $att->clock_out_local }}</td>
                    <td class="tabular-nums font-semibold">{{ number_format($att->raw_overtime_hours, 2) }} j</td>
                    <td>
                        <div class="flex items-center gap-1">
                            <form method="POST" action="{{ route('crew.anomalies.overtime', $att) }}" class="flex items-center gap-1">
                                @csrf
                                <input type="hidden" name="decision" value="approve">
                                <input type="number" step="0.5" name="approved_hours" value="{{ $att->raw_overtime_hours }}" class="crew-input py-1 w-20 text-xs tabular-nums">
                                <button type="submit" class="crew-icon-btn" title="Setujui Lembur" aria-label="Setujui Lembur">
                                    <svg class="w-4 h-4" style="color: var(--ok);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('crew.anomalies.overtime', $att) }}">
                                @csrf
                                <input type="hidden" name="decision" value="reject">
                                <button type="submit" class="crew-icon-btn" title="Tolak Lembur" aria-label="Tolak Lembur">
                                    <svg class="w-4 h-4" style="color: var(--danger);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center crew-muted py-8">Tidak ada lembur menunggu verifikasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @else
    <div tabindex="0" role="region" aria-label="Setengah Hari" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr><th>Tanggal</th><th>Pekerja</th><th>Site</th><th>Durasi</th><th>Bobot</th><th>Dispensasi</th></tr>
            </thead>
            <tbody>
                @forelse($halfDays as $att)
                <tr>
                    <th class="sticky-col tabular-nums">{{ $att->work_date->format('d/m/Y') }}</th>
                    <td class="font-medium">{{ $att->user?->name }}</td>
                    <td class="text-xs crew-muted">{{ $att->site?->site_code }}</td>
                    <td class="tabular-nums">{{ number_format($att->work_hours, 2) }} j</td>
                    <td class="tabular-nums font-semibold">0.50</td>
                    <td>
                        <form method="POST" action="{{ route('crew.anomalies.override-day', $att) }}">
                            @csrf
                            <input type="hidden" name="day_value" value="1.00">
                            <button type="submit" class="crew-icon-btn" title="Override ke 1.00 Hari Penuh" aria-label="Override ke 1.00">
                                <svg class="w-4 h-4" style="color: var(--ok);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center crew-muted py-8">Tidak ada catatan setengah hari.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
