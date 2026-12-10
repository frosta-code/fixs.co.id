<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('project_sites')) {
            Schema::create('project_sites', function (Blueprint $table) {
                $table->id();
                $table->string('site_code', 30)->unique();
                $table->string('site_name', 150);
                $table->string('island_region', 80);
                $table->text('address')->nullable();
                $table->decimal('latitude', 10, 8);
                $table->decimal('longitude', 11, 8);
                $table->unsignedInteger('radius_meters')->default(250);
                $table->string('timezone', 40)->default('Asia/Jakarta');
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->enum('status', ['mobilization', 'active', 'completed'])->default('active');
                $table->timestamps();

                $table->index('status', 'idx_sites_status');
                $table->index('island_region', 'idx_sites_region');
            });
        }

        if (!Schema::hasTable('shifts')) {
            Schema::create('shifts', function (Blueprint $table) {
                $table->id();
                $table->string('shift_code', 30)->unique();
                $table->string('shift_name', 100);
                $table->time('start_time');
                $table->time('end_time');
                $table->boolean('is_overnight')->default(false);
                $table->unsignedInteger('break_minutes')->default(60);
                $table->unsignedInteger('grace_minutes')->default(15);
                $table->decimal('min_full_day_hours', 4, 2)->default(4.00);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('crew_users')) {
            Schema::create('crew_users', function (Blueprint $table) {
                $table->id();
                $table->string('employee_number', 50)->unique();
                $table->string('name', 150);
                $table->string('phone', 30)->nullable()->unique();
                $table->string('password');
                $table->string('supervisor_pin_hash')->nullable();
                $table->enum('role', ['worker', 'supervisor', 'hr', 'director', 'superadmin'])->default('worker');
                $table->enum('worker_type', ['daily', 'contract', 'staff', 'supervisor'])->default('daily');
                $table->string('job_title', 100)->nullable();
                $table->string('team_name', 80)->nullable();
                $table->foreignId('active_site_id')->nullable()->constrained('project_sites')->nullOnDelete();
                $table->foreignId('default_shift_id')->nullable()->constrained('shifts')->nullOnDelete();
                $table->boolean('is_active')->default(true);
                $table->enum('theme_mode', ['light', 'dark', 'system'])->default('system');
                $table->rememberToken();
                $table->timestamps();

                $table->index(['active_site_id', 'is_active'], 'idx_crew_users_site_active');
                $table->index('worker_type', 'idx_crew_users_worker_type');
            });
        }

        if (!Schema::hasTable('site_assignments')) {
            Schema::create('site_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('crew_users')->cascadeOnDelete();
                $table->foreignId('site_id')->constrained('project_sites')->cascadeOnDelete();
                $table->foreignId('shift_id')->nullable()->constrained('shifts')->nullOnDelete();
                $table->string('role_at_site', 80)->nullable();
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('assigned_by')->nullable()->constrained('crew_users')->nullOnDelete();
                $table->timestamps();

                $table->index(['user_id', 'start_date', 'end_date'], 'idx_sa_user_dates');
                $table->index(['site_id', 'start_date', 'end_date'], 'idx_sa_site_dates');
            });
        }

        if (!Schema::hasTable('holidays')) {
            Schema::create('holidays', function (Blueprint $table) {
                $table->id();
                $table->date('holiday_date')->unique();
                $table->string('holiday_name', 120);
                $table->boolean('is_national')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {
                $table->id();
                $table->char('clock_in_uuid', 36)->nullable()->unique();
                $table->char('clock_out_uuid', 36)->nullable()->unique();
                $table->foreignId('user_id')->constrained('crew_users')->cascadeOnDelete();
                $table->foreignId('site_id')->constrained('project_sites')->restrictOnDelete();
                $table->foreignId('shift_id')->nullable()->constrained('shifts')->nullOnDelete();
                $table->unsignedSmallInteger('shift_slot')->default(0);
                $table->date('work_date');
                $table->string('site_timezone', 40)->default('Asia/Jakarta');

                $table->enum('day_status', ['present', 'half_day', 'standby_weather', 'mobilization', 'permission', 'sick', 'absent'])->default('present');
                $table->decimal('day_value', 3, 2)->default(1.00);

                $table->timestamp('clock_in_utc')->nullable();
                $table->decimal('clock_in_lat', 10, 8)->nullable();
                $table->decimal('clock_in_lng', 11, 8)->nullable();
                $table->unsignedInteger('clock_in_accuracy_m')->nullable();
                $table->unsignedInteger('clock_in_distance_m')->nullable();
                $table->string('clock_in_photo_path', 255)->nullable();
                $table->string('clock_in_gdrive_id', 128)->nullable();
                $table->decimal('clock_in_photo_kb', 6, 2)->nullable();
                $table->timestamp('clock_in_captured_device_at')->nullable();
                $table->timestamp('clock_in_synced_at')->nullable();

                $table->timestamp('clock_out_utc')->nullable();
                $table->decimal('clock_out_lat', 10, 8)->nullable();
                $table->decimal('clock_out_lng', 11, 8)->nullable();
                $table->unsignedInteger('clock_out_accuracy_m')->nullable();
                $table->unsignedInteger('clock_out_distance_m')->nullable();
                $table->string('clock_out_photo_path', 255)->nullable();
                $table->string('clock_out_gdrive_id', 128)->nullable();
                $table->decimal('clock_out_photo_kb', 6, 2)->nullable();
                $table->timestamp('clock_out_captured_device_at')->nullable();
                $table->timestamp('clock_out_synced_at')->nullable();

                $table->enum('capture_mode', ['self_mobile', 'supervisor_kiosk', 'hr_manual'])->default('self_mobile');
                $table->foreignId('recorded_by')->nullable()->constrained('crew_users')->nullOnDelete();
                $table->string('device_fingerprint', 120)->nullable();

                $table->boolean('is_offline_capture')->default(false);
                $table->boolean('is_out_of_geofence')->default(false);
                $table->text('out_of_geofence_reason')->nullable();
                $table->json('anomaly_flags')->nullable();
                $table->enum('verification_status', ['auto_valid', 'needs_review', 'verified', 'rejected'])->default('auto_valid');
                $table->foreignId('verified_by')->nullable()->constrained('crew_users')->nullOnDelete();
                $table->timestamp('verified_at')->nullable();

                $table->unsignedInteger('lateness_minutes')->default(0);
                $table->enum('lateness_status', ['on_time', 'grace_period', 'pending_review', 'waived', 'penalized'])->default('on_time');
                $table->text('lateness_reason')->nullable();

                $table->decimal('work_hours', 5, 2)->default(0.00);
                $table->decimal('raw_overtime_hours', 5, 2)->default(0.00);
                $table->decimal('approved_overtime_hours', 5, 2)->default(0.00);
                $table->enum('overtime_status', ['none', 'pending_approval', 'approved', 'rejected'])->default('none');
                $table->boolean('is_holiday_overtime')->default(false);
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'work_date', 'shift_slot'], 'uq_user_work_date_slot');
                $table->index(['work_date', 'site_id'], 'idx_att_work_date_site');
                $table->index(['verification_status', 'work_date'], 'idx_att_verification');
                $table->index(['overtime_status', 'work_date'], 'idx_att_overtime_status');
            });
        }

        if (!Schema::hasTable('attendance_requests')) {
            Schema::create('attendance_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('crew_users')->cascadeOnDelete();
                $table->foreignId('site_id')->constrained('project_sites')->restrictOnDelete();
                $table->enum('request_type', ['permission', 'sick', 'overtime', 'correction', 'mobilization']);
                $table->date('start_date');
                $table->date('end_date');
                $table->decimal('overtime_hours', 4, 2)->default(0.00);
                $table->timestamp('correction_clock_in')->nullable();
                $table->timestamp('correction_clock_out')->nullable();
                $table->text('reason');
                $table->string('attachment_path', 255)->nullable();
                $table->string('attachment_gdrive_id', 128)->nullable();
                $table->enum('status_level1', ['pending', 'approved', 'rejected'])->default('pending');
                $table->foreignId('approved_by_level1')->nullable()->constrained('crew_users')->nullOnDelete();
                $table->timestamp('level1_at')->nullable();
                $table->enum('status_level2', ['pending', 'approved', 'rejected'])->default('pending');
                $table->foreignId('approved_by_level2')->nullable()->constrained('crew_users')->nullOnDelete();
                $table->timestamp('level2_at')->nullable();
                $table->text('rejection_note')->nullable();
                $table->timestamps();

                $table->index(['site_id', 'start_date', 'end_date'], 'idx_req_site_dates');
                $table->index(['status_level1', 'status_level2'], 'idx_req_status');
            });
        }

        if (!Schema::hasTable('attendance_period_locks')) {
            Schema::create('attendance_period_locks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('site_id')->nullable()->constrained('project_sites')->cascadeOnDelete();
                $table->date('start_date');
                $table->date('end_date');
                $table->boolean('is_locked')->default(true);
                $table->string('lock_note', 255)->nullable();
                $table->foreignId('locked_by')->constrained('crew_users')->restrictOnDelete();
                $table->timestamp('locked_at')->useCurrent();
                $table->foreignId('unlocked_by')->nullable()->constrained('crew_users')->nullOnDelete();
                $table->timestamp('unlocked_at')->nullable();
                $table->text('unlock_reason')->nullable();

                $table->index(['site_id', 'is_locked', 'start_date', 'end_date'], 'idx_lock_range');
            });
        }

        if (!Schema::hasTable('crew_app_settings')) {
            Schema::create('crew_app_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->longText('value')->nullable();
                $table->foreignId('updated_by')->nullable()->constrained('crew_users')->nullOnDelete();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            });
        }

        if (!Schema::hasTable('crew_audit_logs')) {
            Schema::create('crew_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('actor_id')->nullable()->constrained('crew_users')->nullOnDelete();
                $table->string('action', 80);
                $table->string('target_type', 80)->nullable();
                $table->unsignedBigInteger('target_id')->nullable();
                $table->json('payload_json')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['actor_id', 'created_at'], 'idx_crew_audit_actor_time');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('crew_audit_logs');
        Schema::dropIfExists('crew_app_settings');
        Schema::dropIfExists('attendance_period_locks');
        Schema::dropIfExists('attendance_requests');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('site_assignments');
        Schema::dropIfExists('crew_users');
        Schema::dropIfExists('shifts');
        Schema::dropIfExists('project_sites');
    }
};
