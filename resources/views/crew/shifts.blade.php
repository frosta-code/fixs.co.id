@extends('crew.layouts.app')
@section('title', 'Shift & Hari Libur')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Master Shift --}}
    <section class="space-y-3">
        <div class="flex items-center justify-between">
            <h1 class="text-lg font-bold">Shift</h1>
            <button type="button" onclick="document.getElementById('shift-dialog').showModal()" class="crew-btn-primary px-3.5 py-1.5 text-xs">Tambah</button>
        </div>

        <div tabindex="0" role="region" aria-label="Daftar Shift" class="table-wrapper">
            <table class="crew-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Jam</th>
                        <th>Toleransi</th>
                        <th>Min. Full</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shifts as $sh)
                    <tr>
                        <th class="sticky-col">
                            <div class="font-mono text-xs">{{ $sh->shift_code }}</div>
                            <div class="text-[11px] crew-muted font-normal">{{ $sh->shift_name }}</div>
                        </th>
                        <td class="tabular-nums whitespace-nowrap">
                            {{ substr($sh->start_time, 0, 5) }}–{{ substr($sh->end_time, 0, 5) }}
                            @if($sh->is_overnight)<span class="text-[11px] crew-muted">(+1h)</span>@endif
                        </td>
                        <td class="tabular-nums">{{ $sh->grace_minutes }}m</td>
                        <td class="tabular-nums">{{ number_format($sh->min_full_day_hours, 1) }}j</td>
                        <td>
                            <form method="POST" action="{{ route('crew.shifts.destroy', $sh) }}" onsubmit="return confirm('Hapus shift?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="crew-icon-btn" title="Hapus" aria-label="Hapus">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center crew-muted py-6">Belum ada shift.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Master Hari Libur Nasional --}}
    <section class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold">Hari Libur</h2>
            <button type="button" onclick="document.getElementById('holiday-dialog').showModal()" class="crew-btn-primary px-3.5 py-1.5 text-xs">Tambah</button>
        </div>

        <div tabindex="0" role="region" aria-label="Daftar Hari Libur" class="table-wrapper">
            <table class="crew-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($holidays as $h)
                    <tr>
                        <th class="sticky-col tabular-nums">{{ $h->holiday_date->format('d/m/Y') }}</th>
                        <td>{{ $h->holiday_name }}</td>
                        <td>
                            <form method="POST" action="{{ route('crew.holidays.destroy', $h) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="crew-icon-btn" title="Hapus" aria-label="Hapus">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center crew-muted py-6">Belum ada hari libur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Shift Modal --}}
<dialog id="shift-dialog" class="crew-dialog" closedby="any" aria-labelledby="sh-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="sh-title" class="text-sm font-bold">Shift Baru</h1>
        <form method="dialog"><button type="submit" class="crew-icon-btn" aria-label="Tutup"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button></form>
    </div>
    <form method="POST" action="{{ route('crew.shifts.store') }}" class="p-4 space-y-3">
        @csrf
        <div class="grid grid-cols-2 gap-2.5">
            <div><label class="block text-xs crew-muted mb-1">Kode</label><input name="shift_code" required class="crew-input" placeholder="SH-PAGI"></div>
            <div><label class="block text-xs crew-muted mb-1">Nama</label><input name="shift_name" required class="crew-input" placeholder="Shift Pagi"></div>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <div><label class="block text-xs crew-muted mb-1">Mulai</label><input type="time" name="start_time" value="08:00" required class="crew-input"></div>
            <div><label class="block text-xs crew-muted mb-1">Selesai</label><input type="time" name="end_time" value="17:00" required class="crew-input"></div>
        </div>
        <div class="grid grid-cols-3 gap-2.5">
            <div><label class="block text-xs crew-muted mb-1">Istirahat (m)</label><input type="number" name="break_minutes" value="60" required class="crew-input"></div>
            <div><label class="block text-xs crew-muted mb-1">Toleransi (m)</label><input type="number" name="grace_minutes" value="15" required class="crew-input"></div>
            <div><label class="block text-xs crew-muted mb-1">Min. Full (j)</label><input type="number" step="0.5" name="min_full_day_hours" value="4.0" required class="crew-input"></div>
        </div>
        <label class="flex items-center gap-2 text-xs cursor-pointer">
            <input type="checkbox" name="is_overnight" value="1">
            <span>Shift Malam (Overnight / lintas tengah malam)</span>
        </label>
        <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Simpan</button>
    </form>
</dialog>

{{-- Holiday Modal --}}
<dialog id="holiday-dialog" class="crew-dialog" closedby="any" aria-labelledby="hol-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="hol-title" class="text-sm font-bold">Hari Libur Nasional</h1>
        <form method="dialog"><button type="submit" class="crew-icon-btn" aria-label="Tutup"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button></form>
    </div>
    <form method="POST" action="{{ route('crew.holidays.store') }}" class="p-4 space-y-3">
        @csrf
        <div><label class="block text-xs crew-muted mb-1">Tanggal</label><input type="date" name="holiday_date" required class="crew-input"></div>
        <div><label class="block text-xs crew-muted mb-1">Nama Hari Libur</label><input name="holiday_name" required class="crew-input" placeholder="Hari Raya ..."></div>
        <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Simpan</button>
    </form>
</dialog>
@endsection
