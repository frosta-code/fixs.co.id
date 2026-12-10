@extends('crew.layouts.app')
@section('title', 'Pengaturan')

@section('content')
<div class="space-y-6">
    <h1 class="text-lg font-bold">Pengaturan</h1>

    <form method="POST" action="{{ route('crew.settings.update') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @csrf
        {{-- Branding & HR Rules --}}
        <section class="crew-card p-5 space-y-4">
            <h2 class="text-xs font-semibold crew-muted uppercase tracking-wider">Branding & Aturan HR</h2>

            <div>
                <label class="block text-xs crew-muted mb-1">Nama Entitas</label>
                <input name="company_name" value="{{ $settings['company_name'] }}" required class="crew-input">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs crew-muted mb-1">Logo Light (SVG/PNG)</label>
                    <input type="file" name="company_logo_light" accept=".png,.svg,.webp,.jpg" class="crew-input text-xs">
                </div>
                <div>
                    <label class="block text-xs crew-muted mb-1">Logo Dark (SVG/PNG)</label>
                    <input type="file" name="company_logo_dark" accept=".png,.svg,.webp,.jpg" class="crew-input text-xs">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2.5">
                <div>
                    <label class="block text-xs crew-muted mb-1">Min. Lembur (m)</label>
                    <input type="number" name="overtime_min_minutes" value="{{ $settings['overtime_min_minutes'] }}" required class="crew-input tabular-nums">
                </div>
                <div>
                    <label class="block text-xs crew-muted mb-1">Pembulatan (m)</label>
                    <input type="number" name="overtime_rounding_minutes" value="{{ $settings['overtime_rounding_minutes'] }}" required class="crew-input tabular-nums">
                </div>
                <div>
                    <label class="block text-xs crew-muted mb-1">Bobot SC</label>
                    <select name="standby_day_value" class="crew-input">
                        <option value="1.00" @selected($settings['standby_day_value'] == '1.00')>1.00</option>
                        <option value="0.50" @selected($settings['standby_day_value'] == '0.50')>0.50</option>
                    </select>
                </div>
            </div>

            {{-- 3-State Theme Preference (Light / Dark / System) --}}
            <div class="pt-2 border-t crew-border space-y-1.5">
                <span class="block text-xs crew-muted">Tema Tampilan</span>
                <div class="flex items-center gap-2 text-xs">
                    <button type="button" onclick="window.CrewTheme.set('system')" class="crew-btn-ghost px-3 py-1.5">System</button>
                    <button type="button" onclick="window.CrewTheme.set('light')" class="crew-btn-ghost px-3 py-1.5">Light</button>
                    <button type="button" onclick="window.CrewTheme.set('dark')" class="crew-btn-ghost px-3 py-1.5">Dark</button>
                </div>
            </div>
        </section>

        {{-- Google Drive Storage Config --}}
        <section class="crew-card p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-semibold crew-muted uppercase tracking-wider">Google Drive Storage</h2>
                <span class="dot {{ $settings['gdrive_enabled'] && $settings['gdrive_has_json'] ? 'dot-ok' : 'dot-muted' }}" title="{{ $settings['gdrive_enabled'] ? 'Aktif' : 'Fallback Lokal' }}"></span>
            </div>

            @if(auth('crew')->user()->role === 'superadmin')
                <label class="flex items-center gap-2 text-xs cursor-pointer">
                    <input type="checkbox" name="gdrive_enabled" value="1" @checked($settings['gdrive_enabled'])>
                    <span>Aktifkan Auto-Upload ke Google Drive</span>
                </label>

                <div>
                    <label class="block text-xs crew-muted mb-1">Root Folder ID (Opsional)</label>
                    <input name="gdrive_root_folder_id" value="{{ $settings['gdrive_root_folder_id'] }}" class="crew-input font-mono text-xs" placeholder="Folder ID di Google Drive">
                </div>

                <div>
                    <label class="block text-xs crew-muted mb-1">Service Account JSON {{ $settings['gdrive_has_json'] ? '(Tersimpan — kosongkan jika tidak diubah)' : '' }}</label>
                    <textarea name="gdrive_service_account_json" rows="4" class="crew-input font-mono text-xs" placeholder='{"type":"service_account","client_email":"...","private_key":"..."}'></textarea>
                </div>
            @else
                <div class="text-xs crew-muted py-4">Konfigurasi kredensial Google Drive hanya dapat diubah oleh Superadmin.</div>
            @endif

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="crew-btn-primary px-5 py-2 text-xs">Simpan</button>
                @if(auth('crew')->user()->role === 'superadmin' && $settings['gdrive_has_json'])
                <button type="submit" formaction="{{ route('crew.settings.test-gdrive') }}" class="crew-btn-ghost px-4 py-2 text-xs">Tes Koneksi</button>
                @endif
            </div>
        </section>
    </form>

    {{-- Audit Log --}}
    <section class="space-y-2">
        <h2 class="text-xs font-semibold crew-muted uppercase tracking-wider">Audit Log</h2>
        <div tabindex="0" role="region" aria-label="Audit Log Sistem" class="table-wrapper">
            <table class="crew-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aktor</th>
                        <th>Aksi</th>
                        <th>Target</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auditLogs as $al)
                    <tr>
                        <th class="sticky-col tabular-nums text-xs">{{ $al->created_at?->format('d/m H:i') }}</th>
                        <td>{{ $al->actor?->name ?? 'System' }}</td>
                        <td class="font-mono text-xs">{{ $al->action }}</td>
                        <td class="text-xs crew-muted">{{ $al->target_type }} {{ $al->target_id ? '#' . $al->target_id : '' }}</td>
                        <td class="text-xs crew-muted tabular-nums">{{ $al->ip_address }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center crew-muted py-6">Belum ada log.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
