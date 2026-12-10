@extends('crew.layouts.app')
@section('title', 'Pengajuan')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-3">
            <h1 class="text-lg font-bold">Pengajuan</h1>
            <div class="flex items-center gap-1 text-xs">
                @foreach(['all' => 'Semua', 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $k => $lbl)
                    <a href="{{ route('crew.requests.index', ['status' => $k]) }}"
                       class="px-2.5 py-1 rounded-md {{ $statusFilter === $k ? 'font-semibold' : 'crew-muted' }}"
                       @if($statusFilter === $k) style="background: var(--surface-hover); color: var(--text);" @endif>{{ $lbl }}</a>
                @endforeach
            </div>
        </div>
        <button type="button" onclick="document.getElementById('req-modal').showModal()" class="crew-btn-primary px-3.5 py-1.5 text-xs">Buat</button>
    </div>

    <div tabindex="0" role="region" aria-label="Daftar Pengajuan" class="table-wrapper">
        <table class="crew-table">
            <thead>
                <tr>
                    <th>Pekerja</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Alasan</th>
                    <th>L1</th>
                    <th>L2</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <th class="sticky-col">
                        <div>{{ $req->user?->name }}</div>
                        <div class="text-[11px] crew-muted font-normal">{{ $req->site?->site_code }}</div>
                    </th>
                    <td class="uppercase text-xs font-semibold">{{ $req->request_type }}</td>
                    <td class="tabular-nums whitespace-nowrap">
                        {{ $req->start_date->format('d/m') }}@if($req->end_date->ne($req->start_date)) – {{ $req->end_date->format('d/m') }}@endif
                        @if($req->overtime_hours > 0)<div class="text-[11px] crew-muted">{{ $req->overtime_hours }} jam</div>@endif
                    </td>
                    <td class="max-w-xs truncate" title="{{ $req->reason }}">{{ $req->reason }}</td>
                    <td>
                        <span class="dot {{ $req->status_level1 === 'approved' ? 'dot-ok' : ($req->status_level1 === 'rejected' ? 'dot-danger' : 'dot-warn') }}" title="L1: {{ $req->status_level1 }}"></span>
                    </td>
                    <td>
                        <span class="dot {{ $req->status_level2 === 'approved' ? 'dot-ok' : ($req->status_level2 === 'rejected' ? 'dot-danger' : 'dot-warn') }}" title="L2: {{ $req->status_level2 }}"></span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            @if($req->attachment_url)
                            <button type="button" onclick="window.CrewPhoto.open('{{ $req->attachment_url }}', 'Lampiran {{ $req->user?->name }}')" class="crew-icon-btn" title="Lihat Lampiran" aria-label="Lihat Lampiran">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            </button>
                            @endif

                            @if($req->final_status === 'pending' && ($user->isHrOrAbove() || ($user->role === 'supervisor' && $req->status_level1 === 'pending')))
                            <form method="POST" action="{{ route('crew.requests.approve', $req) }}">
                                @csrf
                                <button type="submit" class="crew-icon-btn" title="Setujui" aria-label="Setujui">
                                    <svg class="w-4 h-4" style="color: var(--ok);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('crew.requests.reject', $req) }}">
                                @csrf
                                <button type="submit" class="crew-icon-btn" title="Tolak" aria-label="Tolak">
                                    <svg class="w-4 h-4" style="color: var(--danger);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center crew-muted py-8">Belum ada pengajuan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $requests->links() }}</div>
</div>

{{-- Create Request Modal --}}
<dialog id="req-modal" class="crew-dialog" closedby="any" aria-labelledby="req-modal-title">
    <div class="p-4 border-b crew-border flex items-center justify-between">
        <h1 id="req-modal-title" class="text-sm font-bold">Pengajuan Baru</h1>
        <form method="dialog">
            <button type="submit" class="crew-icon-btn" title="Tutup" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </form>
    </div>
    <form method="POST" action="{{ route('crew.requests.store') }}" enctype="multipart/form-data" class="p-4 space-y-3">
        @csrf
        <div class="space-y-1">
            <label class="block text-xs crew-muted">Jenis</label>
            <select id="req-type-select" name="request_type" class="crew-input" required>
                <option value="permission">Izin (I)</option>
                <option value="sick">Sakit (S)</option>
                <option value="overtime">Lembur / SPL</option>
                <option value="correction">Koreksi Absen</option>
                <option value="mobilization">Mobilisasi / Perjalanan (MB)</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <div class="space-y-1">
                <label class="block text-xs crew-muted">Mulai</label>
                <input type="date" name="start_date" value="{{ now('Asia/Jakarta')->toDateString() }}" required class="crew-input">
            </div>
            <div class="space-y-1">
                <label class="block text-xs crew-muted">Selesai</label>
                <input type="date" name="end_date" value="{{ now('Asia/Jakarta')->toDateString() }}" required class="crew-input">
            </div>
        </div>

        <div id="req-ot-wrap" class="hidden space-y-1">
            <label class="block text-xs crew-muted">Jam Lembur</label>
            <input type="number" step="0.5" min="0.5" max="16" name="overtime_hours" class="crew-input" placeholder="2.0">
        </div>

        <div id="req-corr-wrap" class="hidden grid grid-cols-2 gap-2">
            <div class="space-y-1">
                <label class="block text-xs crew-muted">Jam Masuk</label>
                <input type="time" name="correction_clock_in" class="crew-input">
            </div>
            <div class="space-y-1">
                <label class="block text-xs crew-muted">Jam Pulang</label>
                <input type="time" name="correction_clock_out" class="crew-input">
            </div>
        </div>

        <div class="space-y-1">
            <label class="block text-xs crew-muted">Alasan</label>
            <textarea name="reason" rows="3" required class="crew-input" placeholder="Keterangan singkat..."></textarea>
        </div>

        <div class="space-y-1">
            <label class="block text-xs crew-muted">Lampiran (Opsional / Surat Dokter)</label>
            <input type="file" name="attachment" accept="image/*,.pdf" class="crew-input text-xs">
        </div>

        <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Simpan</button>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
document.getElementById('req-type-select')?.addEventListener('change', (e) => {
    const v = e.target.value;
    document.getElementById('req-ot-wrap').classList.toggle('hidden', v !== 'overtime');
    document.getElementById('req-corr-wrap').classList.toggle('hidden', v !== 'correction');
});
</script>
@endpush
