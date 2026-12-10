<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\CrewAuditLog;
use App\Models\Crew\Holiday;
use App\Models\Crew\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShiftHolidayController extends Controller
{
    public function index()
    {
        return view('crew.shifts', [
            'shifts' => Shift::orderBy('shift_code')->get(),
            'holidays' => Holiday::orderByDesc('holiday_date')->get(),
        ]);
    }

    public function storeShift(Request $request)
    {
        $validated = $request->validate([
            'shift_code' => 'required|string|max:30|unique:shifts,shift_code',
            'shift_name' => 'required|string|max:100',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'is_overnight' => 'nullable|boolean',
            'break_minutes' => 'required|integer|min:0|max:240',
            'grace_minutes' => 'required|integer|min:0|max:120',
            'min_full_day_hours' => 'required|numeric|min:1|max:12',
        ]);

        $validated['is_overnight'] = $request->boolean('is_overnight');
        $shift = Shift::create($validated);
        CrewAuditLog::record(Auth::guard('crew')->id(), 'shift.created', 'Shift', $shift->id);

        return redirect()->route('crew.shifts.index')->with('success', 'Shift ditambahkan.');
    }

    public function updateShift(Request $request, Shift $shift)
    {
        $validated = $request->validate([
            'shift_code' => 'required|string|max:30|unique:shifts,shift_code,' . $shift->id,
            'shift_name' => 'required|string|max:100',
            'start_time' => 'required',
            'end_time' => 'required',
            'is_overnight' => 'nullable|boolean',
            'break_minutes' => 'required|integer|min:0|max:240',
            'grace_minutes' => 'required|integer|min:0|max:120',
            'min_full_day_hours' => 'required|numeric|min:1|max:12',
        ]);

        $validated['is_overnight'] = $request->boolean('is_overnight');
        $shift->update($validated);
        CrewAuditLog::record(Auth::guard('crew')->id(), 'shift.updated', 'Shift', $shift->id);

        return redirect()->route('crew.shifts.index')->with('success', 'Shift diperbarui.');
    }

    public function destroyShift(Shift $shift)
    {
        $shift->delete();
        CrewAuditLog::record(Auth::guard('crew')->id(), 'shift.deleted', 'Shift', $shift->id);

        return redirect()->route('crew.shifts.index')->with('success', 'Shift dihapus.');
    }

    public function storeHoliday(Request $request)
    {
        $validated = $request->validate([
            'holiday_date' => 'required|date|unique:holidays,holiday_date',
            'holiday_name' => 'required|string|max:120',
            'is_national' => 'nullable|boolean',
        ]);

        $validated['is_national'] = $request->boolean('is_national', true);
        $holiday = Holiday::create($validated);
        CrewAuditLog::record(Auth::guard('crew')->id(), 'holiday.created', 'Holiday', $holiday->id);

        return redirect()->route('crew.shifts.index')->with('success', 'Hari libur ditambahkan.');
    }

    public function destroyHoliday(Holiday $holiday)
    {
        $holiday->delete();
        CrewAuditLog::record(Auth::guard('crew')->id(), 'holiday.deleted', 'Holiday', $holiday->id);

        return redirect()->route('crew.shifts.index')->with('success', 'Hari libur dihapus.');
    }
}
