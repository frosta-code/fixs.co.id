<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <title>Batch ID Card — {{ $companyName }}</title>
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { font-family: 'Inter', 'Noto Sans', Arial, sans-serif; margin: 0; background: #F1F5F9; color: #0F172A; }
        .bar { display: flex; align-items: center; justify-content: space-between; padding: 10px 18px; background: #18181B; color: #FAFAFA; font-size: 12px; }
        .btn { padding: 7px 14px; border-radius: 6px; border: 0; background: #F97316; color: #fff; font-weight: 700; cursor: pointer; font-size: 12px; }
        .sheet { max-width: 210mm; margin: 16px auto; display: grid; grid-template-columns: repeat(3, 54mm); gap: 8mm; justify-content: center; }
        .idcard {
            position: relative; width: 54mm; height: 85.6mm; border-radius: 3.5mm; overflow: hidden;
            background: linear-gradient(155deg, #111318 0%, #18181B 58%, #27272A 100%);
            color: #FAFAFA; border: 0.3mm solid #3F3F46;
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 4mm 3.8mm 3.5mm; page-break-inside: avoid;
        }
        .wave { position: absolute; inset: 0; pointer-events: none; }
        .slot { width: 11mm; height: 2mm; border-radius: 99px; background: #09090B; border: 0.25mm solid #3F3F46; margin: 0 auto 2.5mm; }
        .head { position: relative; z-index: 2; display: flex; align-items: center; justify-content: space-between; }
        .head img { height: 4.5mm; width: auto; }
        .role-tag { font-size: 6pt; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #FB923C; }
        .avatar-wrap { position: relative; z-index: 2; margin: 2.2mm auto 2mm; width: 20.5mm; height: 24mm; border-radius: 3mm; padding: 0.7mm; background: linear-gradient(145deg, #F97316, #27272A); }
        .avatar-inner { width: 100%; height: 100%; border-radius: 2.3mm; overflow: hidden; background: #27272A; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14pt; color: #FAFAFA; }
        .avatar-inner img { width: 100%; height: 100%; object-fit: cover; }
        .info { position: relative; z-index: 2; text-align: center; padding: 0 0.8mm; }
        .name { font-size: 9pt; font-weight: 800; line-height: 1.18; text-wrap: balance; word-break: keep-all; overflow-wrap: break-word; }
        .name-sub { font-size: 7.2pt; font-weight: 600; color: #D4D4D8; line-height: 1.2; margin-top: 0.4mm; text-wrap: balance; word-break: keep-all; overflow-wrap: break-word; }
        .job { font-size: 6.6pt; color: #A1A1AA; margin-top: 0.9mm; margin-bottom: 1.8mm; }
        .nip { display: inline-block; font-family: ui-monospace, monospace; font-size: 8pt; font-weight: 700; letter-spacing: 0.08em; padding: 0.8mm 2.5mm; border-radius: 1.5mm; background: rgba(249, 115, 22, 0.16); border: 0.25mm solid rgba(249, 115, 22, 0.45); color: #FDBA74; }
        .meta { position: relative; z-index: 2; border-top: 0.25mm solid rgba(255,255,255,0.12); padding-top: 2mm; margin-top: 2mm; display: grid; grid-template-columns: 1fr 1fr; gap: 1.5mm; font-size: 6pt; }
        .meta-lbl { color: #71717A; text-transform: uppercase; letter-spacing: 0.06em; font-size: 5pt; }
        .meta-val { color: #E4E4E7; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .foot { position: relative; z-index: 2; display: flex; align-items: center; justify-content: space-between; font-size: 5.2pt; color: #71717A; padding-top: 1.5mm; }
        @media print {
            body { background: #fff; }
            .bar { display: none; }
            .sheet { margin: 0; gap: 6mm; }
        }
    </style>
</head>
<body>
    <div class="bar">
        <span>Batch ID Card CR80 Portrait ({{ $workers->count() }} kartu) — {{ $companyName }}</span>
        <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        @foreach($workers as $w)
        <div class="idcard">
            <svg class="wave" viewBox="0 0 216 342" fill="none" preserveAspectRatio="none">
                <path d="M-20 230 C 40 190, 120 270, 240 210 L 240 360 L -20 360 Z" fill="#F97316" fill-opacity="0.10"/>
                <path d="M-20 275 C 60 235, 140 315, 240 260 L 240 360 L -20 360 Z" fill="#F97316" fill-opacity="0.16"/>
                <circle cx="192" cy="36" r="54" fill="#F97316" fill-opacity="0.08"/>
            </svg>
            <div>
                <div class="slot"></div>
                <div class="head">
                    <img src="{{ asset('storage/crew_branding/frosta-logo-dark.png') }}" alt="FIXS Frosta">
                    <span class="role-tag">{{ strtoupper($w->role) }}</span>
                </div>
                <div class="avatar-wrap">
                    <div class="avatar-inner">
                        @if($w->photo_url)
                            <img src="{{ $w->photo_url }}" alt="{{ $w->name }}">
                        @else
                            {{ strtoupper(substr($w->name, 0, 2)) }}
                        @endif
                    </div>
                </div>
                @php $cardName = $w->splitCardName(); @endphp
                <div class="info">
                    <div class="name">{{ $cardName['primary'] }}</div>
                    @if($cardName['secondary'])
                        <div class="name-sub">{{ $cardName['secondary'] }}</div>
                    @endif
                    <div class="job">{{ $w->job_title ?: ucfirst($w->role) }}</div>
                    <div class="nip">{{ $w->employee_number }}</div>
                </div>
            </div>
            <div>
                <div class="meta">
                    <div>
                        <div class="meta-lbl">Site Proyek</div>
                        <div class="meta-val">{{ $w->activeSite?->site_code ?? 'HQ' }} · {{ $w->activeSite?->island_region ?? 'Pusat' }}</div>
                    </div>
                    <div style="text-align: right;">
                        <div class="meta-lbl">Regu / Tipe</div>
                        <div class="meta-val">{{ $w->team_name ?: ucfirst($w->worker_type) }}</div>
                    </div>
                </div>
                <div class="foot">
                    <span>PT FROSTA INTI KREASI</span>
                    <span>fixs.co.id</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</body>
</html>
