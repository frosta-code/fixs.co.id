<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\CrewAuditLog;
use App\Models\Crew\CrewUser;
use App\Models\Crew\ProjectSite;
use App\Models\Crew\Shift;
use App\Models\Crew\SiteAssignment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WorkerController extends Controller
{
    private function buildFilteredQuery(Request $request)
    {
        $query = CrewUser::with(['activeSite', 'defaultShift', 'assignments.site'])
            ->orderByDesc('id');

        if ($request->filled('site_id')) {
            $query->where('active_site_id', $request->input('site_id'));
        }
        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }
        if ($request->filled('worker_type')) {
            $query->where('worker_type', $request->input('worker_type'));
        }
        if ($request->filled('search')) {
            $s = trim($request->input('search'));
            $query->where(fn ($q) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('employee_number', 'like', "%{$s}%")
                ->orWhere('phone', 'like', "%{$s}%"));
        }

        return $query;
    }

    public function index(Request $request)
    {
        $viewMode = $request->input('view', 'table') === 'cards' ? 'cards' : 'table';
        $query = $this->buildFilteredQuery($request);

        $cardWorkers = $viewMode === 'cards'
            ? (clone $query)->orderBy('employee_number')->get()
            : collect();

        return view('crew.workers', [
            'viewMode' => $viewMode,
            'workers' => $query->paginate(25)->withQueryString(),
            'cardWorkers' => $cardWorkers,
            'sites' => ProjectSite::orderBy('site_name')->get(),
            'shifts' => Shift::orderBy('shift_name')->get(),
            'nextWorkerNip' => CrewUser::generateNextWorkerNip(),
            'isSuperadmin' => Auth::guard('crew')->user()->role === 'superadmin',
        ]);
    }

    public function batchIdCards(Request $request)
    {
        $workers = $this->buildFilteredQuery($request)->orderBy('employee_number')->get();
        return view('crew.workers-idcards-print', [
            'workers' => $workers,
            'companyName' => \App\Models\Crew\CrewAppSetting::getValue('company_name', 'PT Frosta Inti Kreasi'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_number' => 'required_unless:role,worker|nullable|string|max:50|unique:crew_users,employee_number',
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30|unique:crew_users,phone',
            'password' => 'required|string|min:6',
            'supervisor_pin' => 'nullable|digits_between:4,6',
            'role' => 'required|in:worker,supervisor,hr,director,superadmin',
            'worker_type' => 'required|in:daily,contract,staff,supervisor',
            'job_title' => 'nullable|string|max:100',
            'team_name' => 'nullable|string|max:80',
            'active_site_id' => 'nullable|exists:project_sites,id',
            'default_shift_id' => 'nullable|exists:shifts,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'photo_base64' => 'nullable|string',
        ]);

        if ($validated['role'] === 'superadmin' && Auth::guard('crew')->user()->role !== 'superadmin') {
            abort(403);
        }

        // Auto-generate WRK### NIP only for worker role
        $nip = $validated['role'] === 'worker'
            ? CrewUser::generateNextWorkerNip()
            : trim((string) $validated['employee_number']);

        $photoPath = $this->handlePhotoUpload($request, $nip);
        $actorId = Auth::guard('crew')->id();

        DB::transaction(function () use ($validated, $nip, $photoPath, $actorId) {
            $canUsePin = in_array($validated['role'], ['supervisor', 'hr', 'superadmin'], true);
            $pin = ($canUsePin && !empty($validated['supervisor_pin'])) ? $validated['supervisor_pin'] : null;

            $worker = CrewUser::create([
                'employee_number' => $nip,
                'name' => $validated['name'],
                'photo_path' => $photoPath,
                'phone' => !empty($validated['phone']) ? $validated['phone'] : null,
                'password' => Hash::make($validated['password']),
                'password_encrypted' => Crypt::encryptString($validated['password']),
                'supervisor_pin_hash' => $pin ? Hash::make($pin) : null,
                'supervisor_pin_encrypted' => $pin ? Crypt::encryptString($pin) : null,
                'role' => $validated['role'],
                'worker_type' => $validated['worker_type'],
                'job_title' => $validated['job_title'] ?? null,
                'team_name' => $validated['team_name'] ?? null,
                'active_site_id' => $validated['active_site_id'] ?? null,
                'default_shift_id' => $validated['default_shift_id'] ?? null,
                'is_active' => true,
            ]);

            if ($worker->active_site_id) {
                SiteAssignment::create([
                    'user_id' => $worker->id,
                    'site_id' => $worker->active_site_id,
                    'shift_id' => $worker->default_shift_id,
                    'role_at_site' => $worker->job_title,
                    'start_date' => now('Asia/Jakarta')->toDateString(),
                    'assigned_by' => $actorId,
                    'notes' => 'Penugasan awal',
                ]);
            }

            CrewAuditLog::record($actorId, 'worker.created', 'CrewUser', $worker->id, [
                'employee_number' => $worker->employee_number,
                'role' => $worker->role,
            ]);
        });

        return redirect()->route('crew.workers.index')->with('success', "Pekerja ditambahkan (NIP: {$nip}).");
    }

    public function update(Request $request, CrewUser $worker)
    {
        $validated = $request->validate([
            'employee_number' => 'required|string|max:50|unique:crew_users,employee_number,' . $worker->id,
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30|unique:crew_users,phone,' . $worker->id,
            'supervisor_pin' => 'nullable|digits_between:4,6',
            'role' => 'required|in:worker,supervisor,hr,director,superadmin',
            'worker_type' => 'required|in:daily,contract,staff,supervisor',
            'job_title' => 'nullable|string|max:100',
            'team_name' => 'nullable|string|max:80',
            'default_shift_id' => 'nullable|exists:shifts,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'photo_base64' => 'nullable|string',
        ]);

        if ($validated['role'] === 'superadmin' && Auth::guard('crew')->user()->role !== 'superadmin') {
            abort(403);
        }

        $data = [
            'employee_number' => $validated['employee_number'],
            'name' => $validated['name'],
            'phone' => !empty($validated['phone']) ? $validated['phone'] : null,
            'role' => $validated['role'],
            'worker_type' => $validated['worker_type'],
            'job_title' => $validated['job_title'] ?? null,
            'team_name' => $validated['team_name'] ?? null,
            'default_shift_id' => $validated['default_shift_id'] ?? null,
        ];

        $canUsePin = in_array($validated['role'], ['supervisor', 'hr', 'superadmin'], true);
        if (!$canUsePin) {
            $data['supervisor_pin_hash'] = null;
            $data['supervisor_pin_encrypted'] = null;
        } elseif (!empty($validated['supervisor_pin'])) {
            $data['supervisor_pin_hash'] = Hash::make($validated['supervisor_pin']);
            $data['supervisor_pin_encrypted'] = Crypt::encryptString($validated['supervisor_pin']);
        }

        $newPhoto = $this->handlePhotoUpload($request, $validated['employee_number']);
        if ($newPhoto) {
            if ($worker->photo_path) {
                Storage::disk('public')->delete($worker->photo_path);
            }
            $data['photo_path'] = $newPhoto;
        }

        $worker->update($data);
        CrewAuditLog::record(Auth::guard('crew')->id(), 'worker.updated', 'CrewUser', $worker->id);

        return redirect()->route('crew.workers.index')->with('success', 'Data pekerja diperbarui.');
    }

    /**
     * Mutasi Site tanpa memutus histori absensi lama (PRD Story 4).
     */
    public function mutate(Request $request, CrewUser $worker)
    {
        $validated = $request->validate([
            'new_site_id' => 'required|exists:project_sites,id',
            'new_shift_id' => 'nullable|exists:shifts,id',
            'start_date' => 'required|date',
            'role_at_site' => 'nullable|string|max:80',
            'notes' => 'nullable|string|max:500',
        ]);

        $actorId = Auth::guard('crew')->id();
        $oldSiteId = $worker->active_site_id;
        $endDatePrev = Carbon::parse($validated['start_date'])->subDay()->toDateString();

        DB::transaction(function () use ($worker, $validated, $actorId, $oldSiteId, $endDatePrev) {
            SiteAssignment::where('user_id', $worker->id)
                ->whereNull('end_date')
                ->update(['end_date' => $endDatePrev]);

            SiteAssignment::create([
                'user_id' => $worker->id,
                'site_id' => $validated['new_site_id'],
                'shift_id' => $validated['new_shift_id'] ?? $worker->default_shift_id,
                'role_at_site' => $validated['role_at_site'] ?? $worker->job_title,
                'start_date' => $validated['start_date'],
                'notes' => $validated['notes'] ?? 'Mutasi site',
                'assigned_by' => $actorId,
            ]);

            $worker->update([
                'active_site_id' => $validated['new_site_id'],
                'default_shift_id' => $validated['new_shift_id'] ?? $worker->default_shift_id,
            ]);

            CrewAuditLog::record($actorId, 'worker.mutated', 'CrewUser', $worker->id, [
                'from_site_id' => $oldSiteId,
                'to_site_id' => $validated['new_site_id'],
                'start_date' => $validated['start_date'],
            ]);
        });

        return redirect()->route('crew.workers.index')->with('success', 'Mutasi site tercatat; histori lama tetap terjaga.');
    }

    public function toggleActive(CrewUser $worker)
    {
        if ($worker->id === Auth::guard('crew')->id()) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }

        $worker->update(['is_active' => !$worker->is_active]);
        CrewAuditLog::record(Auth::guard('crew')->id(), 'worker.toggle_active', 'CrewUser', $worker->id, ['is_active' => $worker->is_active]);

        return back()->with('success', $worker->is_active ? 'Pekerja diaktifkan.' : 'Pekerja dinonaktifkan.');
    }

    public function resetPassword(Request $request, CrewUser $worker)
    {
        $validated = $request->validate([
            'new_password' => 'required|string|min:6',
        ]);

        $worker->update([
            'password' => Hash::make($validated['new_password']),
            'password_encrypted' => Crypt::encryptString($validated['new_password']),
        ]);
        CrewAuditLog::record(Auth::guard('crew')->id(), 'worker.reset_password', 'CrewUser', $worker->id);

        return back()->with('success', 'Kata sandi ' . $worker->name . ' direset.');
    }

    /**
     * Save worker profile photo from standard file input, drag-drop, clipboard paste, or live camera base64.
     */
    private function handlePhotoUpload(Request $request, string $nip): ?string
    {
        if ($request->hasFile('photo')) {
            return $request->file('photo')->store('crew_profiles', 'public');
        }

        $base64 = trim((string) $request->input('photo_base64', ''));
        if ($base64 === '') {
            return null;
        }

        $ext = 'jpg';
        $raw = $base64;
        if (preg_match('/^data:image\/(\w+);base64,/', $base64, $m)) {
            $ext = strtolower($m[1]) === 'png' ? 'png' : (strtolower($m[1]) === 'webp' ? 'webp' : 'jpg');
            $raw = substr($base64, strpos($base64, ',') + 1);
        }

        $binary = base64_decode($raw, true);
        if ($binary === false || strlen($binary) > 4 * 1024 * 1024) {
            return null;
        }

        $relPath = 'crew_profiles/' . Str::slug($nip, '_') . '_' . now()->format('YmdHis') . '_' . Str::random(4) . '.' . $ext;
        Storage::disk('public')->put($relPath, $binary);

        return $relPath;
    }
}
