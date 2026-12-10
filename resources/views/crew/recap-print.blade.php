<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <title>Rekap Absensi — PT Frosta Inti Kreasi ({{ $recap['start_date'] }} s/d {{ $recap['end_date'] }})</title>
    <style>
        @page { size: A4 landscape; margin: 14mm; }
        body { font-family: 'Noto Sans', Arial, sans-serif; color: #0F172A; font-size: 11px; margin: 0; background: #fff; }
        .toolbar { display: flex; justify-content: flex-end; gap: 8px; padding: 10px 16px; border-bottom: 1px solid #E2E8F0; background: #F8FAFC; }
        .btn { padding: 6px 14px; border-radius: 6px; border: 1px solid #18181B; background: #18181B; color: #fff; font-weight: 600; cursor: pointer; font-size: 12px; }
        .sheet { padding: 16px 20px; }
        .kop { display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #0F172A; padding-bottom: 10px; margin-bottom: 14px; }
        .kop-brand { display: flex; align-items: center; gap: 12px; }
        .monogram { width: 42px; height: 42px; border-radius: 8px; background: #18181B; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 15px; }
        h1 { font-size: 15px; margin: 0; letter-spacing: 0.3px; }
        .sub { color: #64748B; font-size: 10px; margin-top: 2px; }
        .meta { text-align: right; font-size: 10px; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #CBD5E1; padding: 5px 6px; text-align: left; }
        th { background: #F1F5F9; font-weight: 700; font-size: 10px; }
        td.num, th.num { text-align: right; font-variant-numeric: tabular-nums; }
        .sigs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 32px; text-align: center; page-break-inside: avoid; }
        .sig-box { padding-top: 52px; border-bottom: 1px solid #0F172A; width: 70%; margin: 0 auto 6px; }
        @media print { .toolbar { display: none; } .sheet { padding: 0; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="kop">
            <div class="kop-brand">
                @if($logoLight)
                    <img src="{{ asset('storage/' . $logoLight) }}" alt="FIXS" style="height: 36px; width: auto; display: block;">
                @else
                    <div class="monogram">FIK</div>
                @endif
                <div>
                    <h1>PT FROSTA INTI KREASI</h1>
                    <div class="sub">REKAPITULASI KEHADIRAN TENAGA KERJA PROYEK (FIXS CREW-SITE)</div>
                </div>
            </div>
            <div class="meta">
                <div><strong>Periode:</strong> {{ $recap['start_date'] }} s/d {{ $recap['end_date'] }}</div>
                <div><strong>Site:</strong> {{ $selectedSites }}</div>
                <div><strong>Dicetak:</strong> {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB ({{ $printedBy }})</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Site</th>
                    <th>Tipe</th>
                    <th class="num">H</th>
                    <th class="num">0.5</th>
                    <th class="num">Bobot</th>
                    <th class="num">Jam Kerja</th>
                    <th class="num">Lembur Sah</th>
                    <th class="num">Telat &gt;15m</th>
                    <th class="num">SC</th>
                    <th class="num">MB</th>
                    <th class="num">I</th>
                    <th class="num">S</th>
                    <th class="num">A</th>
                    <th>Rincian Site</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recap['summary'] as $idx => $row)
                <tr>
                    <td class="num">{{ $idx + 1 }}</td>
                    <td>{{ $row['user']->employee_number }}</td>
                    <td><strong>{{ $row['user']->name }}</strong></td>
                    <td>{{ $row['site_code'] }}</td>
                    <td>{{ $row['user']->worker_type }}</td>
                    <td class="num">{{ $row['present_full'] }}</td>
                    <td class="num">{{ $row['half_days'] }}</td>
                    <td class="num"><strong>{{ number_format($row['day_value_total'], 2) }}</strong></td>
                    <td class="num">{{ number_format($row['work_hours_total'], 1) }}</td>
                    <td class="num">{{ number_format($row['approved_ot_total'], 1) }}</td>
                    <td class="num">{{ $row['late_count'] > 0 ? $row['late_count'] . ' (' . $row['late_minutes_total'] . 'm)' : '-' }}</td>
                    <td class="num">{{ $row['standby_count'] }}</td>
                    <td class="num">{{ $row['mobilization_count'] }}</td>
                    <td class="num">{{ $row['permission_count'] }}</td>
                    <td class="num">{{ $row['sick_count'] }}</td>
                    <td class="num">{{ $row['alpha_count'] }}</td>
                    <td>{{ collect($row['site_breakdown'])->map(fn($v, $k) => "$k:$v")->implode(', ') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="sigs">
            <div>
                <div>Disiapkan oleh,</div>
                <div class="sig-box"></div>
                <div><strong>HR PT Frosta Inti Kreasi</strong></div>
            </div>
            <div>
                <div>Diperiksa oleh,</div>
                <div class="sig-box"></div>
                <div><strong>Site Manager / Mandor</strong></div>
            </div>
            <div>
                <div>Diketahui oleh,</div>
                <div class="sig-box"></div>
                <div><strong>Manajemen / Direktur</strong></div>
            </div>
        </div>
    </div>
</body>
</html>
