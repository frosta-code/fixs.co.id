<?php

namespace Database\Seeders;

use App\Models\Crew\Attendance;
use App\Models\Crew\CrewAppSetting;
use App\Models\Crew\CrewUser;
use App\Models\Crew\Holiday;
use App\Models\Crew\ProjectSite;
use App\Models\Crew\Shift;
use App\Models\Crew\SiteAssignment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class CrewSiteSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default App Settings (Official Frosta Inti Kreasi Logos)
        CrewAppSetting::setValue('company_name', 'PT Frosta Inti Kreasi');
        CrewAppSetting::setValue('company_logo_light', 'crew_branding/frosta-logo-light.png');
        CrewAppSetting::setValue('company_logo_dark', 'crew_branding/frosta-logo-dark.png');
        CrewAppSetting::setValue('company_icon', 'crew_branding/fixs-icon-dark.png');
        CrewAppSetting::setValue('overtime_min_minutes', 60);
        CrewAppSetting::setValue('overtime_rounding_minutes', 30);
        CrewAppSetting::setValue('standby_day_value', '1.00');

        // 2. Project Sites: Bengkulu (WIB) & Bali (WITA) — Proyek Sekolah Rakyat
        $siteBengkulu = ProjectSite::updateOrCreate(
            ['site_code' => 'BKL-SR'],
            [
                'site_name' => 'Proyek Sekolah Rakyat — Bengkulu',
                'island_region' => 'Bengkulu',
                'address' => 'Kota Bengkulu, Provinsi Bengkulu',
                'latitude' => -3.79284500,
                'longitude' => 102.26076400,
                'radius_meters' => 300,
                'timezone' => 'Asia/Jakarta',
                'start_date' => '2026-01-10',
                'status' => 'active',
            ]
        );

        $siteBali = ProjectSite::updateOrCreate(
            ['site_code' => 'BAL-SR'],
            [
                'site_name' => 'Proyek Sekolah Rakyat — Bali',
                'island_region' => 'Bali',
                'address' => 'Kabupaten Badung / Denpasar, Provinsi Bali',
                'latitude' => -8.67045800,
                'longitude' => 115.21262900,
                'radius_meters' => 300,
                'timezone' => 'Asia/Makassar',
                'start_date' => '2026-02-01',
                'status' => 'active',
            ]
        );

        // 3. Shifts (Reguler & Overnight)
        $shiftPagi = Shift::firstOrCreate(
            ['shift_code' => 'SH-PAGI'],
            [
                'shift_name' => 'Shift Pagi Reguler',
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'is_overnight' => false,
                'break_minutes' => 60,
                'grace_minutes' => 15,
                'min_full_day_hours' => 4.00,
            ]
        );

        $shiftMalam = Shift::firstOrCreate(
            ['shift_code' => 'SH-MALAM'],
            [
                'shift_name' => 'Shift Malam (Overnight)',
                'start_time' => '20:00:00',
                'end_time' => '05:00:00',
                'is_overnight' => true,
                'break_minutes' => 60,
                'grace_minutes' => 15,
                'min_full_day_hours' => 4.00,
            ]
        );

        // Clean out old dummy sites (KLT-01, PAP-02, JKT-HQ) & old dummy field accounts (keeping HR/Director/Superadmin)
        $oldSiteIds = ProjectSite::whereIn('site_code', ['KLT-01', 'PAP-02', 'JKT-HQ'])->pluck('id');
        if ($oldSiteIds->isNotEmpty()) {
            CrewUser::whereIn('active_site_id', $oldSiteIds)->update(['active_site_id' => null]);
            Attendance::whereIn('site_id', $oldSiteIds)->delete();
            SiteAssignment::whereIn('site_id', $oldSiteIds)->delete();
            ProjectSite::whereIn('id', $oldSiteIds)->delete();
        }
        CrewUser::whereIn('employee_number', ['SPV001', 'MANDOR-01', 'KRY-01'])->delete();

        // 4. Users: Keep HQ/Management/HR/Superadmin + 1 Mandor & 2 Workers per site (Bengkulu & Bali)
        $usersData = [
            // HQ / Management / HR / Superadmin
            [
                'employee_number' => 'IT001',
                'name' => 'Admin IT FIXS',
                'phone' => '08110000001',
                'plain_password' => 'CrewAdmin#2026',
                'plain_pin' => '1234',
                'role' => 'superadmin',
                'worker_type' => 'staff',
                'job_title' => 'IT Administrator',
                'team_name' => 'HQ',
                'active_site_id' => null,
                'default_shift_id' => $shiftPagi->id,
            ],
            [
                'employee_number' => 'HR-FROSTA',
                'name' => 'HR PT Frosta Inti Kreasi',
                'phone' => '08120000001',
                'plain_password' => 'FrostaHR#2026',
                'plain_pin' => '1234',
                'role' => 'hr',
                'worker_type' => 'staff',
                'job_title' => 'HR Operations',
                'team_name' => 'HRD',
                'active_site_id' => null,
                'default_shift_id' => $shiftPagi->id,
            ],
            [
                'employee_number' => 'HR001',
                'name' => 'Siti Rahmawati (HR)',
                'phone' => '08110000002',
                'plain_password' => 'CrewHR#2026',
                'plain_pin' => '1234',
                'role' => 'hr',
                'worker_type' => 'staff',
                'job_title' => 'HR Operations',
                'team_name' => 'HRD',
                'active_site_id' => null,
                'default_shift_id' => $shiftPagi->id,
            ],
            [
                'employee_number' => 'DIR001',
                'name' => 'Hendra Wijaya (Direktur)',
                'phone' => '08110000003',
                'plain_password' => 'CrewDir#2026',
                'plain_pin' => null,
                'role' => 'director',
                'worker_type' => 'staff',
                'job_title' => 'Direktur Operasional',
                'team_name' => 'Manajemen',
                'active_site_id' => null,
                'default_shift_id' => $shiftPagi->id,
            ],

            // === SITE BENGKULU (Proyek Sekolah Rakyat — WIB): 1 Mandor + 2 Workers ===
            [
                'employee_number' => 'MANDOR-BKL',
                'name' => 'Budi Santoso (Mandor Bengkulu)',
                'phone' => '08120000101',
                'plain_password' => 'MandorBkl#2026',
                'plain_pin' => '1234',
                'role' => 'supervisor',
                'worker_type' => 'supervisor',
                'job_title' => 'Mandor Lapangan',
                'team_name' => 'Regu Bengkulu',
                'active_site_id' => $siteBengkulu->id,
                'default_shift_id' => $shiftPagi->id,
            ],
            [
                'employee_number' => 'WRK001',
                'name' => 'Ahmad Fauzi',
                'phone' => '08110000005',
                'plain_password' => 'CrewWork#2026',
                'plain_pin' => null,
                'role' => 'worker',
                'worker_type' => 'daily',
                'job_title' => 'Tukang Beton',
                'team_name' => 'Regu Bengkulu',
                'active_site_id' => $siteBengkulu->id,
                'default_shift_id' => $shiftPagi->id,
            ],
            [
                'employee_number' => 'WRK002',
                'name' => 'Dedi Kurniawan',
                'phone' => '08110000006',
                'plain_password' => 'CrewWork#2026',
                'plain_pin' => null,
                'role' => 'worker',
                'worker_type' => 'contract',
                'job_title' => 'Operator Alat',
                'team_name' => 'Regu Bengkulu',
                'active_site_id' => $siteBengkulu->id,
                'default_shift_id' => $shiftPagi->id,
            ],

            // === SITE BALI (Proyek Sekolah Rakyat — WITA): 1 Mandor + 2 Workers ===
            [
                'employee_number' => 'MANDOR-BAL',
                'name' => 'I Wayan Putra (Mandor Bali)',
                'phone' => '08120000201',
                'plain_password' => 'MandorBal#2026',
                'plain_pin' => '1234',
                'role' => 'supervisor',
                'worker_type' => 'supervisor',
                'job_title' => 'Mandor Lapangan',
                'team_name' => 'Regu Bali',
                'active_site_id' => $siteBali->id,
                'default_shift_id' => $shiftPagi->id,
            ],
            [
                'employee_number' => 'WRK003',
                'name' => 'I Made Surya',
                'phone' => '08110000007',
                'plain_password' => 'CrewWork#2026',
                'plain_pin' => null,
                'role' => 'worker',
                'worker_type' => 'daily',
                'job_title' => 'Welder',
                'team_name' => 'Regu Bali',
                'active_site_id' => $siteBali->id,
                'default_shift_id' => $shiftPagi->id,
            ],
            [
                'employee_number' => 'WRK004',
                'name' => 'I Ketut Bagus',
                'phone' => '08110000008',
                'plain_password' => 'CrewWork#2026',
                'plain_pin' => null,
                'role' => 'worker',
                'worker_type' => 'daily',
                'job_title' => 'Helper Konstruksi',
                'team_name' => 'Regu Bali',
                'active_site_id' => $siteBali->id,
                'default_shift_id' => $shiftPagi->id,
            ],
        ];

        $seededUsers = [];
        foreach ($usersData as $uData) {
            $plainPass = $uData['plain_password'];
            $plainPin = $uData['plain_pin'];
            unset($uData['plain_password'], $uData['plain_pin']);

            $uData['password'] = Hash::make($plainPass);
            $uData['password_encrypted'] = Crypt::encryptString($plainPass);
            $uData['supervisor_pin_hash'] = $plainPin ? Hash::make($plainPin) : null;
            $uData['supervisor_pin_encrypted'] = $plainPin ? Crypt::encryptString($plainPin) : null;

            $u = CrewUser::updateOrCreate(['employee_number' => $uData['employee_number']], $uData);
            $seededUsers[$u->employee_number] = $u;

            if ($u->active_site_id && !SiteAssignment::where('user_id', $u->id)->where('site_id', $u->active_site_id)->exists()) {
                SiteAssignment::create([
                    'user_id' => $u->id,
                    'site_id' => $u->active_site_id,
                    'shift_id' => $u->default_shift_id,
                    'role_at_site' => $u->job_title,
                    'start_date' => '2026-01-10',
                    'notes' => 'Penugasan Proyek Sekolah Rakyat',
                ]);
            }
        }

        // 5. National Holidays sample
        Holiday::firstOrCreate(['holiday_date' => '2026-08-17'], ['holiday_name' => 'Hari Kemerdekaan RI', 'is_national' => true]);
        Holiday::firstOrCreate(['holiday_date' => '2026-12-25'], ['holiday_name' => 'Hari Raya Natal', 'is_national' => true]);

        // 6. Sample Attendances on Bengkulu & Bali sites
        $todayBkl = Carbon::now('Asia/Jakarta')->toDateString();
        $yesterdayBkl = Carbon::now('Asia/Jakarta')->subDay()->toDateString();
        $todayBal = Carbon::now('Asia/Makassar')->toDateString();

        // Bengkulu WRK001 yesterday: present + 2.0h raw overtime pending approval
        Attendance::updateOrCreate(
            ['user_id' => $seededUsers['WRK001']->id, 'work_date' => $yesterdayBkl, 'shift_slot' => 0],
            [
                'site_id' => $siteBengkulu->id,
                'shift_id' => $shiftPagi->id,
                'site_timezone' => 'Asia/Jakarta',
                'day_status' => 'present',
                'day_value' => 1.00,
                'clock_in_utc' => Carbon::parse($yesterdayBkl . ' 07:55:00', 'Asia/Jakarta')->setTimezone('UTC'),
                'clock_in_distance_m' => 45,
                'clock_in_accuracy_m' => 18,
                'clock_out_utc' => Carbon::parse($yesterdayBkl . ' 19:15:00', 'Asia/Jakarta')->setTimezone('UTC'),
                'clock_out_distance_m' => 52,
                'clock_out_accuracy_m' => 20,
                'capture_mode' => 'self_mobile',
                'verification_status' => 'auto_valid',
                'lateness_minutes' => 0,
                'lateness_status' => 'on_time',
                'work_hours' => 10.33,
                'raw_overtime_hours' => 2.00,
                'approved_overtime_hours' => 0.00,
                'overtime_status' => 'pending_approval',
            ]
        );

        // Bengkulu WRK002 yesterday: late 32m needing HR review
        Attendance::updateOrCreate(
            ['user_id' => $seededUsers['WRK002']->id, 'work_date' => $yesterdayBkl, 'shift_slot' => 0],
            [
                'site_id' => $siteBengkulu->id,
                'shift_id' => $shiftPagi->id,
                'site_timezone' => 'Asia/Jakarta',
                'day_status' => 'present',
                'day_value' => 1.00,
                'clock_in_utc' => Carbon::parse($yesterdayBkl . ' 08:32:00', 'Asia/Jakarta')->setTimezone('UTC'),
                'clock_in_distance_m' => 110,
                'clock_in_accuracy_m' => 25,
                'clock_out_utc' => Carbon::parse($yesterdayBkl . ' 17:05:00', 'Asia/Jakarta')->setTimezone('UTC'),
                'capture_mode' => 'supervisor_kiosk',
                'recorded_by' => $seededUsers['MANDOR-BKL']->id,
                'anomaly_flags' => ['late_over_grace'],
                'verification_status' => 'needs_review',
                'lateness_minutes' => 32,
                'lateness_status' => 'pending_review',
                'lateness_reason' => 'Kendala akses jalan menuju site Sekolah Rakyat Bengkulu',
                'work_hours' => 7.55,
            ]
        );

        // Bali WRK003 today: Standby Cuaca (SC)
        Attendance::updateOrCreate(
            ['user_id' => $seededUsers['WRK003']->id, 'work_date' => $todayBal, 'shift_slot' => 0],
            [
                'site_id' => $siteBali->id,
                'shift_id' => $shiftPagi->id,
                'site_timezone' => 'Asia/Makassar',
                'day_status' => 'standby_weather',
                'day_value' => 1.00,
                'clock_in_utc' => now('UTC'),
                'capture_mode' => 'supervisor_kiosk',
                'recorded_by' => $seededUsers['MANDOR-BAL']->id,
                'verification_status' => 'auto_valid',
                'notes' => '[Standby/Cuaca] Hujan deras di lokasi Sekolah Rakyat Bali',
            ]
        );
    }
}
