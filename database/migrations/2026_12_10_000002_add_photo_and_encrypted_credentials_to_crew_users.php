<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crew_users', function (Blueprint $table) {
            if (!Schema::hasColumn('crew_users', 'photo_path')) {
                $table->string('photo_path', 255)->nullable()->after('name');
            }
            if (!Schema::hasColumn('crew_users', 'password_encrypted')) {
                $table->text('password_encrypted')->nullable()->after('password');
            }
            if (!Schema::hasColumn('crew_users', 'supervisor_pin_encrypted')) {
                $table->text('supervisor_pin_encrypted')->nullable()->after('supervisor_pin_hash');
            }
        });
    }

    public function down(): void
    {
        Schema::table('crew_users', function (Blueprint $table) {
            $cols = array_filter(
                ['photo_path', 'password_encrypted', 'supervisor_pin_encrypted'],
                fn ($c) => Schema::hasColumn('crew_users', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
