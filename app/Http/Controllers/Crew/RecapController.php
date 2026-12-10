<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\AttendancePeriodLock;
use App\Models\Crew\CrewAppSetting;
use App\Models\Crew\CrewAuditLog;
use App\Models\Crew\ProjectSite;
use App\Services\Crew\RecapBuilderService;
use App\Services\Crew\XlsxExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecapController extends Controller
{
    public function __construct(
        private readonly RecapBuilderService $recapBuilder,
        private readonly XlsxExportService $xlsxExporter
    ) {}

    private function extractFilters(Request $request): array
    {
        return [
            'preset' => $request->input('preset'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'site_ids' => array_filter((array) $request->input('site_ids', [])),
            'island_region' => $request->input('island_region'),
            'worker_type' => $request->input('worker_type'),
            'team_or_job' => $request->input('team_or_job'),
            'status_filter' => $request->input('status_filter'),
            'search' => $request->input('search'),
        ];
    }

    public function index(Request $request)
    {
        $filters = $this->extractFilters($request);
        $recap = $this->recapBuilder->build($filters);
        $tab = $request->input('tab', 'summary');

        $sites = ProjectSite::orderBy('site_name')->get();
        $regions = $sites->pluck('island_region')->filter()->unique()->values();
        $locks = AttendancePeriodLock::with(['site', 'locker', 'unlocker'])
            ->orderByDesc('locked_at')
            ->limit(25)
            ->get();

        return view('crew.recap', [
            'filters' => $filters,
            'recap' => $recap,
            'tab' => $tab,
            'sites' => $sites,
            'regions' => $regions,
            'locks' => $locks,
        ]);
    }

    public function exportXlsx(Request $request)
    {
        $filters = $this->extractFilters($request);
        $recap = $this->recapBuilder->build($filters);

        // Optional column selector for Sheet 1
        $allSummaryCols = [
            'nip' => 'NIP',
            'name' => 'Nama',
            'site' => 'Site Aktif',
            'type' => 'Tipe',
            'job' => 'Jabatan/Regu',
            'h' => 'Hadir (H)',
            'half' => '0.5 Hari',
            'day_val' => 'Bobot Hari',
            'hours' => 'Jam Kerja',
            'ot' => 'Lembur Sah (Jam)',
            'late' => 'Telat (>15m)',
            'late_m' => 'Menit Telat',
            'sc' => 'Standby (SC)',
            'mb' => 'Mobilisasi (MB)',
            'i' => 'Izin (I)',
            's' => 'Sakit (S)',
            'a' => 'Alpha (A)',
            'split' => 'Rincian Site',
        ];
        $selectedKeys = array_filter((array) $request->input('cols', array_keys($allSummaryCols)));
        $selectedKeys = array_values(array_intersect(array_keys($allSummaryCols), $selectedKeys)) ?: array_keys($allSummaryCols);

        // Sheet 1: Ringkasan
        $sheet1 = [array_map(fn ($k) => $allSummaryCols[$k], $selectedKeys)];
        foreach ($recap['summary'] as $row) {
            $u = $row['user'];
            $splitStr = collect($row['site_breakdown'])->map(fn ($v, $k) => "{$k}:{$v}")->implode(', ');
            $map = [
                'nip' => $u->employee_number,
                'name' => $u->name,
                'site' => $row['site_name'],
                'type' => $u->worker_type,
                'job' => trim(($u->job_title ?? '') . ($u->team_name ? ' / ' . $u->team_name : '')),
                'h' => $row['present_full'],
                'half' => $row['half_days'],
                'day_val' => $row['day_value_total'],
                'hours' => $row['work_hours_total'],
                'ot' => $row['approved_ot_total'],
                'late' => $row['late_count'],
                'late_m' => $row['late_minutes_total'],
                'sc' => $row['standby_count'],
                'mb' => $row['mobilization_count'],
                'i' => $row['permission_count'],
                's' => $row['sick_count'],
                'a' => $row['alpha_count'],
                'split' => $splitStr,
            ];
            $sheet1[] = array_map(fn ($k) => $map[$k], $selectedKeys);
        }

        // Sheet 2: Matriks Harian
        $sheet2Header = ['NIP', 'Nama', 'Site'];
        foreach ($recap['dates'] as $dt) {
            $sheet2Header[] = substr($dt, 8, 2) . '/' . substr($dt, 5, 2);
        }
        $sheet2Header[] = 'Bobot';
        $sheet2 = [$sheet2Header];
        foreach ($recap['matrix'] as $mRow) {
            $line = [$mRow['user']->employee_number, $mRow['user']->name, $mRow['user']->activeSite?->site_code ?? '-'];
            foreach ($recap['dates'] as $dt) {
                $line[] = $mRow['cells'][$dt]['code'] ?? '-';
            }
            $line[] = $mRow['day_value_total'];
            $sheet2[] = $line;
        }

        // Sheet 3: Log Detail
        $sheet3 = [[
            'Tanggal', 'NIP', 'Nama', 'Site', 'TZ', 'Status', 'Bobot', 'Masuk', 'Pulang',
            'Jam Kerja', 'Lembur Sah', 'Telat (m)', 'Jarak In (m)', 'Akurasi In (m)', 'Mode', 'Verifikasi', 'Catatan',
        ]];
        foreach ($recap['logs'] as $log) {
            $sheet3[] = [
                $log->work_date->toDateString(),
                $log->user?->employee_number ?? '-',
                $log->user?->name ?? '-',
                $log->site?->site_code ?? '-',
                $log->site_timezone,
                $log->day_status,
                (float) $log->day_value,
                $log->clock_in_local ?? '-',
                $log->clock_out_local ?? '-',
                (float) $log->work_hours,
                (float) $log->approved_overtime_hours,
                (int) $log->lateness_minutes,
                $log->clock_in_distance_m ?? '-',
                $log->clock_in_accuracy_m ?? '-',
                $log->capture_mode . ($log->is_offline_capture ? ' (offline)' : ''),
                $log->verification_status,
                $log->notes ?? '',
            ];
        }

        $file = $this->xlsxExporter->createWorkbook([
            ['name' => 'Ringkasan', 'rows' => $sheet1],
            ['name' => 'Matriks Harian', 'rows' => $sheet2],
            ['name' => 'Log Detail', 'rows' => $sheet3],
        ]);

        $filename = sprintf('FIXS_Rekap_Absensi_%s_sd_%s.xlsx', $recap['start_date'], $recap['end_date']);
        CrewAuditLog::record(Auth::guard('crew')->id(), 'recap.export_xlsx', null, null, ['range' => $recap['start_date'] . '..' . $recap['end_date']]);

        return response()->download($file, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function exportCsv(Request $request)
    {
        $filters = $this->extractFilters($request);
        $recap = $this->recapBuilder->build($filters);
        $filename = sprintf('FIXS_Rekap_Absensi_%s_sd_%s.csv', $recap['start_date'], $recap['end_date']);

        CrewAuditLog::record(Auth::guard('crew')->id(), 'recap.export_csv', null, null, ['range' => $recap['start_date'] . '..' . $recap['end_date']]);

        return response()->streamDownload(function () use ($recap) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel compatibility
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['NIP', 'Nama', 'Site', 'Tipe', 'Hadir', '0.5', 'Bobot Hari', 'Jam Kerja', 'Lembur Sah', 'Telat >15m', 'Menit Telat', 'SC', 'MB', 'Izin', 'Sakit', 'Alpha', 'Rincian Site']);
            foreach ($recap['summary'] as $row) {
                $u = $row['user'];
                $split = collect($row['site_breakdown'])->map(fn ($v, $k) => "{$k}:{$v}")->implode(' | ');
                fputcsv($out, [
                    $u->employee_number,
                    $u->name,
                    $row['site_name'],
                    $u->worker_type,
                    $row['present_full'],
                    $row['half_days'],
                    $row['day_value_total'],
                    $row['work_hours_total'],
                    $row['approved_ot_total'],
                    $row['late_count'],
                    $row['late_minutes_total'],
                    $row['standby_count'],
                    $row['mobilization_count'],
                    $row['permission_count'],
                    $row['sick_count'],
                    $row['alpha_count'],
                    $split,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function printPdf(Request $request)
    {
        $filters = $this->extractFilters($request);
        $recap = $this->recapBuilder->build($filters);
        $selectedSites = !empty($filters['site_ids'])
            ? ProjectSite::whereIn('id', $filters['site_ids'])->pluck('site_name')->implode(', ')
            : 'Seluruh Site Proyek';

        $pdfLogo = file_exists(storage_path('app/public/crew_branding/fixs-symbol-pdf.png'))
            ? 'crew_branding/fixs-symbol-pdf.png'
            : CrewAppSetting::getValue('company_logo_light');

        return view('crew.recap-print', [
            'recap' => $recap,
            'selectedSites' => $selectedSites,
            'logoLight' => $pdfLogo,
            'printedBy' => Auth::guard('crew')->user()->name,
        ]);
    }

    public function storeLock(Request $request)
    {
        $validated = $request->validate([
            'site_id' => 'nullable|exists:project_sites,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'lock_note' => 'nullable|string|max:255',
        ]);

        $lock = AttendancePeriodLock::create([
            'site_id' => $validated['site_id'] ?: null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'is_locked' => true,
            'lock_note' => $validated['lock_note'] ?? null,
            'locked_by' => Auth::guard('crew')->id(),
            'locked_at' => now(),
        ]);

        CrewAuditLog::record(Auth::guard('crew')->id(), 'period_lock.locked', 'AttendancePeriodLock', $lock->id, $validated);

        return back()->with('success', 'Periode ' . $validated['start_date'] . ' s/d ' . $validated['end_date'] . ' dikunci.');
    }

    public function unlockPeriod(Request $request, AttendancePeriodLock $periodLock)
    {
        $validated = $request->validate([
            'unlock_reason' => 'required|string|max:500',
        ]);

        $periodLock->update([
            'is_locked' => false,
            'unlocked_by' => Auth::guard('crew')->id(),
            'unlocked_at' => now(),
            'unlock_reason' => $validated['unlock_reason'],
        ]);

        CrewAuditLog::record(Auth::guard('crew')->id(), 'period_lock.unlocked', 'AttendancePeriodLock', $periodLock->id, [
            'reason' => $validated['unlock_reason'],
        ]);

        return back()->with('success', 'Kunci periode dibuka dan tercatat di audit log.');
    }
}
