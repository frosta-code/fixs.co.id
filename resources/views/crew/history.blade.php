@extends('crew.layouts.app')
@section('title', 'Riwayat Absensi')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-lg font-bold">Riwayat Absensi</h1>
        <form method="GET" action="{{ route('crew.history') }}" class="flex items-center gap-2">
            <input type="month" name="month" value="{{ $month }}" class="crew-input w-auto" onchange="this.form.submit()">
        </form>
    </div>

    <div tabindex="0" role="region" aria-label="Tabel Riwayat Absensi" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Site</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Jam</th>
                    <th>Lembur</th>
                    <th>Telat</th>
                    <th>Status</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                <tr>
                    <th class="sticky-col tabular-nums">{{ $att->work_date->format('d/m/Y') }}</th>
                    <td>{{ $att->site?->site_code }}</td>
                    <td class="tabular-nums">{{ $att->clock_in_local ?? '-' }}</td>
                    <td class="tabular-nums">{{ $att->clock_out_local ?? '-' }}</td>
                    <td class="tabular-nums">{{ number_format($att->work_hours, 2) }}</td>
                    <td class="tabular-nums">{{ $att->approved_overtime_hours > 0 ? number_format($att->approved_overtime_hours, 2) : '-' }}</td>
                    <td class="tabular-nums">{{ $att->lateness_minutes > 0 ? $att->lateness_minutes . 'm' : '-' }}</td>
                    <td>
                        <div class="flex items-center gap-1.5">
                            @php
                                $d = match($att->verification_status) {
                                    'needs_review' => 'dot-warn',
                                    'rejected' => 'dot-danger',
                                    default => in_array($att->day_status, ['standby_weather', 'mobilization']) ? 'dot-info' : 'dot-ok',
                                };
                            @endphp
                            <span class="dot {{ $d }}"></span>
                            <span class="font-semibold">{{ $att->matrix_code }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            @if($att->clock_in_photo_url)
                            <button type="button" onclick="window.CrewPhoto.open('{{ $att->clock_in_photo_url }}', 'Masuk · {{ $att->work_date->format('d/m/Y') }}')" class="crew-icon-btn" title="Foto Masuk" aria-label="Foto Masuk">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </button>
                            @endif
                            @if($att->clock_out_photo_url)
                            <button type="button" onclick="window.CrewPhoto.open('{{ $att->clock_out_photo_url }}', 'Pulang · {{ $att->work_date->format('d/m/Y') }}')" class="crew-icon-btn" title="Foto Pulang" aria-label="Foto Pulang">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center crew-muted py-8">Belum ada data pada bulan ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
