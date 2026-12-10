@extends('crew.layouts.app')
@section('title', 'Login')

@php
    $companyName = \App\Models\Crew\CrewAppSetting::getValue('company_name', 'PT Frosta Inti Kreasi');
    $logoLight = \App\Models\Crew\CrewAppSetting::getValue('company_logo_light');
    $logoDark = \App\Models\Crew\CrewAppSetting::getValue('company_logo_dark') ?: $logoLight;
@endphp

@section('content')
<div class="min-h-[82vh] flex items-center justify-center px-3">
    <div class="crew-card w-full max-w-sm p-6 sm:p-7 space-y-6">
        <div class="flex items-center justify-between">
            <div class="flex flex-col gap-1.5 min-w-0">
                @if($logoLight)
                    <img src="{{ asset('storage/' . $logoLight) }}" alt="{{ $companyName }}" class="h-7 w-auto max-w-[210px] object-contain object-left crew-only-light">
                    <img src="{{ asset('storage/' . $logoDark) }}" alt="{{ $companyName }}" class="h-7 w-auto max-w-[210px] object-contain object-left crew-only-dark">
                    <span class="text-xs crew-muted">Crew-Site Portal</span>
                @else
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl font-bold text-sm" style="background: var(--btn-bg); color: var(--btn-text);">FIK</span>
                        <div>
                            <h1 class="text-base font-bold leading-tight">FIXS Crew-Site</h1>
                            <p class="text-xs crew-muted">{{ $companyName }}</p>
                        </div>
                    </div>
                @endif
            </div>
            <button type="button" onclick="window.CrewTheme && window.CrewTheme.toggle()" class="crew-icon-btn" title="Ganti Tema" aria-label="Ganti Tema">
                <svg class="w-4 h-4 crew-only-light" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                <svg class="w-4 h-4 crew-only-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="5"/><path stroke-linecap="round" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('crew.login.post') }}" class="space-y-4">
            @csrf
            <div class="space-y-1.5">
                <label for="identity" class="block text-xs font-medium crew-muted">NIP / No. HP</label>
                <input id="identity" name="identity" type="text" value="{{ old('identity') }}" autocomplete="username" required autofocus class="crew-input" placeholder="WRK001 / 0811...">
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-medium crew-muted">Kata Sandi</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required class="crew-input" placeholder="••••••••">
            </div>

            <button type="submit" class="crew-btn-primary w-full py-2.5 text-sm">Login</button>
        </form>
    </div>
</div>
@endsection
