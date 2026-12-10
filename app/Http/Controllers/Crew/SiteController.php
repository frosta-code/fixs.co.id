<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\CrewAuditLog;
use App\Models\Crew\ProjectSite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteController extends Controller
{
    public function index()
    {
        $sites = ProjectSite::withCount(['users as active_workers_count' => fn ($q) => $q->where('is_active', true)])
            ->orderByDesc('status')
            ->orderBy('site_name')
            ->get();

        return view('crew.sites', compact('sites'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_code' => 'required|string|max:30|unique:project_sites,site_code',
            'site_name' => 'required|string|max:150',
            'island_region' => 'required|string|max:80',
            'address' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:50|max:5000',
            'timezone' => 'required|in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:mobilization,active,completed',
        ]);

        $site = ProjectSite::create($validated);
        CrewAuditLog::record(Auth::guard('crew')->id(), 'site.created', 'ProjectSite', $site->id, ['site_code' => $site->site_code]);

        return redirect()->route('crew.sites.index')->with('success', 'Site proyek ditambahkan.');
    }

    public function update(Request $request, ProjectSite $site)
    {
        $validated = $request->validate([
            'site_code' => 'required|string|max:30|unique:project_sites,site_code,' . $site->id,
            'site_name' => 'required|string|max:150',
            'island_region' => 'required|string|max:80',
            'address' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:50|max:5000',
            'timezone' => 'required|in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:mobilization,active,completed',
        ]);

        $site->update($validated);
        CrewAuditLog::record(Auth::guard('crew')->id(), 'site.updated', 'ProjectSite', $site->id, ['site_code' => $site->site_code]);

        return redirect()->route('crew.sites.index')->with('success', 'Site diperbarui.');
    }

    public function destroy(ProjectSite $site)
    {
        if ($site->attendances()->exists()) {
            return back()->with('error', 'Site memiliki histori absensi; ubah status ke Completed.');
        }

        $code = $site->site_code;
        $site->delete();
        CrewAuditLog::record(Auth::guard('crew')->id(), 'site.deleted', 'ProjectSite', null, ['site_code' => $code]);

        return redirect()->route('crew.sites.index')->with('success', 'Site dihapus.');
    }
}
