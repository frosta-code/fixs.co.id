<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\CrewAppSetting;
use App\Models\Crew\CrewAuditLog;
use App\Services\Crew\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function __construct(
        private readonly GoogleDriveService $googleDrive
    ) {}

    public function index()
    {
        $gdrive = $this->googleDrive->getConfig();
        $settings = [
            'company_name' => CrewAppSetting::getValue('company_name', 'PT Frosta Inti Kreasi'),
            'company_logo_light' => CrewAppSetting::getValue('company_logo_light'),
            'company_logo_dark' => CrewAppSetting::getValue('company_logo_dark'),
            'overtime_min_minutes' => CrewAppSetting::getValue('overtime_min_minutes', 60),
            'overtime_rounding_minutes' => CrewAppSetting::getValue('overtime_rounding_minutes', 30),
            'standby_day_value' => CrewAppSetting::getValue('standby_day_value', '1.00'),
            'gdrive_enabled' => !empty($gdrive['enabled']),
            'gdrive_root_folder_id' => $gdrive['root_folder_id'] ?? '',
            'gdrive_has_json' => !empty($gdrive['service_account_json']),
        ];

        $auditLogs = CrewAuditLog::with('actor')
            ->orderByDesc('created_at')
            ->limit(60)
            ->get();

        return view('crew.settings', compact('settings', 'auditLogs'));
    }

    public function update(Request $request)
    {
        $actorId = Auth::guard('crew')->id();

        $validated = $request->validate([
            'company_name' => 'required|string|max:150',
            'overtime_min_minutes' => 'required|integer|min:15|max:240',
            'overtime_rounding_minutes' => 'required|integer|min:5|max:60',
            'standby_day_value' => 'required|in:0.50,1.00',
            'company_logo_light' => 'nullable|file|mimes:png,svg,webp,jpg|max:1024',
            'company_logo_dark' => 'nullable|file|mimes:png,svg,webp,jpg|max:1024',
            'gdrive_enabled' => 'nullable|boolean',
            'gdrive_root_folder_id' => 'nullable|string|max:128',
            'gdrive_service_account_json' => 'nullable|string',
        ]);

        CrewAppSetting::setValue('company_name', $validated['company_name'], $actorId);
        CrewAppSetting::setValue('overtime_min_minutes', (int) $validated['overtime_min_minutes'], $actorId);
        CrewAppSetting::setValue('overtime_rounding_minutes', (int) $validated['overtime_rounding_minutes'], $actorId);
        CrewAppSetting::setValue('standby_day_value', $validated['standby_day_value'], $actorId);

        if ($request->hasFile('company_logo_light')) {
            $path = $request->file('company_logo_light')->store('crew_branding', 'public');
            CrewAppSetting::setValue('company_logo_light', $path, $actorId);
        }
        if ($request->hasFile('company_logo_dark')) {
            $path = $request->file('company_logo_dark')->store('crew_branding', 'public');
            CrewAppSetting::setValue('company_logo_dark', $path, $actorId);
        }

        // Only Superadmin updates Google Drive credentials
        if (Auth::guard('crew')->user()->role === 'superadmin') {
            $existingGdrive = $this->googleDrive->getConfig();
            $newJson = trim((string) ($validated['gdrive_service_account_json'] ?? ''));
            if ($newJson !== '') {
                $decoded = json_decode($newJson, true);
                if (!is_array($decoded) || empty($decoded['client_email']) || empty($decoded['private_key'])) {
                    return back()->with('error', 'Format JSON Service Account Google Drive tidak valid.');
                }
                $existingGdrive['service_account_json'] = $newJson;
            }
            $existingGdrive['enabled'] = $request->boolean('gdrive_enabled');
            $existingGdrive['root_folder_id'] = trim((string) ($validated['gdrive_root_folder_id'] ?? ''));
            CrewAppSetting::setValue('gdrive_config', $existingGdrive, $actorId);
        }

        CrewAuditLog::record($actorId, 'settings.updated', 'CrewAppSetting', null, [
            'overtime_min_minutes' => $validated['overtime_min_minutes'],
            'overtime_rounding_minutes' => $validated['overtime_rounding_minutes'],
            'standby_day_value' => $validated['standby_day_value'],
        ]);

        return redirect()->route('crew.settings.index')->with('success', 'Pengaturan disimpan.');
    }

    public function testGdrive()
    {
        $res = $this->googleDrive->testConnection();
        return back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
