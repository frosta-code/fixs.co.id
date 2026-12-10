<?php

use App\Http\Controllers\Crew\AnomalyController;
use App\Http\Controllers\Crew\AuthController;
use App\Http\Controllers\Crew\DirectorController;
use App\Http\Controllers\Crew\FieldAttendanceController;
use App\Http\Controllers\Crew\KioskController;
use App\Http\Controllers\Crew\PwaController;
use App\Http\Controllers\Crew\RecapController;
use App\Http\Controllers\Crew\RequestController;
use App\Http\Controllers\Crew\SettingController;
use App\Http\Controllers\Crew\ShiftHolidayController;
use App\Http\Controllers\Crew\SiteController;
use App\Http\Controllers\Crew\WorkerController;
use Illuminate\Support\Facades\Route;

// Public PWA endpoints scoped strictly to /crew-site/
Route::get('/manifest.webmanifest', [PwaController::class, 'manifest'])->name('manifest');
Route::get('/sw.js', [PwaController::class, 'serviceWorker'])->name('sw');
Route::get('/icon.svg', [PwaController::class, 'icon'])->name('icon');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:15,1')->name('login.post');

// Authenticated Crew-Site Portal
Route::middleware('crew.auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/theme', [AuthController::class, 'updateTheme'])->name('theme');

    // Field Attendance (All roles)
    Route::get('/', [FieldAttendanceController::class, 'index'])->name('home');
    Route::get('/history', [FieldAttendanceController::class, 'history'])->name('history');
    Route::post('/api/v1/attendance/sync', [FieldAttendanceController::class, 'sync'])->name('api.attendance.sync');

    // Requests (All roles can view/submit own; Supervisor L1 / HR L2 approve)
    Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
    Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
    Route::post('/requests/{attendanceRequest}/approve', [RequestController::class, 'approve'])
        ->middleware('crew.role:supervisor,hr,superadmin')
        ->name('requests.approve');
    Route::post('/requests/{attendanceRequest}/reject', [RequestController::class, 'reject'])
        ->middleware('crew.role:supervisor,hr,superadmin')
        ->name('requests.reject');

    // Mode Mandor / Kiosk (Supervisor, HR, Superadmin)
    Route::middleware('crew.role:supervisor,hr,superadmin')->prefix('kiosk')->name('kiosk.')->group(function () {
        Route::get('/', [KioskController::class, 'index'])->name('index');
        Route::post('/unlock', [KioskController::class, 'unlock'])->name('unlock');
        Route::post('/lock', [KioskController::class, 'lock'])->name('lock');
        Route::get('/workers', [KioskController::class, 'workersJson'])->name('workers');
        Route::post('/standby', [KioskController::class, 'bulkStandby'])->name('standby');
    });

    // HR & Superadmin Operations
    Route::middleware('crew.role:hr,superadmin')->group(function () {
        // Master Sites
        Route::get('/sites', [SiteController::class, 'index'])->name('sites.index');
        Route::post('/sites', [SiteController::class, 'store'])->name('sites.store');
        Route::put('/sites/{site}', [SiteController::class, 'update'])->name('sites.update');
        Route::delete('/sites/{site}', [SiteController::class, 'destroy'])->name('sites.destroy');

        // Master Workers & Site Mutation + Portrait ID Cards
        Route::get('/workers', [WorkerController::class, 'index'])->name('workers.index');
        Route::get('/workers/id-cards/batch', [WorkerController::class, 'batchIdCards'])->name('workers.id-cards.batch');
        Route::post('/workers', [WorkerController::class, 'store'])->name('workers.store');
        Route::put('/workers/{worker}', [WorkerController::class, 'update'])->name('workers.update');
        Route::post('/workers/{worker}/mutate', [WorkerController::class, 'mutate'])->name('workers.mutate');
        Route::post('/workers/{worker}/toggle', [WorkerController::class, 'toggleActive'])->name('workers.toggle');
        Route::post('/workers/{worker}/reset-password', [WorkerController::class, 'resetPassword'])->name('workers.reset-password');

        // Shifts & Holidays
        Route::get('/shifts', [ShiftHolidayController::class, 'index'])->name('shifts.index');
        Route::post('/shifts', [ShiftHolidayController::class, 'storeShift'])->name('shifts.store');
        Route::put('/shifts/{shift}', [ShiftHolidayController::class, 'updateShift'])->name('shifts.update');
        Route::delete('/shifts/{shift}', [ShiftHolidayController::class, 'destroyShift'])->name('shifts.destroy');
        Route::post('/holidays', [ShiftHolidayController::class, 'storeHoliday'])->name('holidays.store');
        Route::delete('/holidays/{holiday}', [ShiftHolidayController::class, 'destroyHoliday'])->name('holidays.destroy');

        // HR Anomaly Radar & Overtime Verification
        Route::get('/anomalies', [AnomalyController::class, 'index'])->name('anomalies.index');
        Route::post('/anomalies/{attendance}/resolve', [AnomalyController::class, 'resolve'])->name('anomalies.resolve');
        Route::post('/anomalies/{attendance}/clock-out-fix', [AnomalyController::class, 'fixClockOut'])->name('anomalies.clock-out-fix');
        Route::post('/anomalies/{attendance}/overtime', [AnomalyController::class, 'decideOvertime'])->name('anomalies.overtime');
        Route::post('/anomalies/{attendance}/override-day', [AnomalyController::class, 'overrideDayValue'])->name('anomalies.override-day');

        // Period Locks
        Route::post('/recap/locks', [RecapController::class, 'storeLock'])->name('recap.locks.store');
        Route::post('/recap/locks/{periodLock}/unlock', [RecapController::class, 'unlockPeriod'])->name('recap.locks.unlock');
    });

    // Flexible Attendance Recap Builder (HR, Director, Superadmin)
    Route::middleware('crew.role:hr,director,superadmin')->prefix('recap')->name('recap.')->group(function () {
        Route::get('/', [RecapController::class, 'index'])->name('index');
        Route::get('/export/xlsx', [RecapController::class, 'exportXlsx'])->name('export.xlsx');
        Route::get('/export/csv', [RecapController::class, 'exportCsv'])->name('export.csv');
        Route::get('/print', [RecapController::class, 'printPdf'])->name('print');
    });

    // Director / Executive Dashboard (Director, HR, Superadmin)
    Route::get('/director', [DirectorController::class, 'index'])
        ->middleware('crew.role:director,hr,superadmin')
        ->name('director.index');

    // System Settings & Audit Logs (Superadmin & HR read/config)
    Route::middleware('crew.role:superadmin,hr')->prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::post('/', [SettingController::class, 'update'])->name('update');
        Route::post('/test-gdrive', [SettingController::class, 'testGdrive'])->name('test-gdrive');
    });
});
