<?php

namespace App\Models\Crew;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Crypt;

class CrewUser extends Authenticatable
{
    protected $table = 'crew_users';

    protected $fillable = [
        'employee_number',
        'name',
        'photo_path',
        'phone',
        'password',
        'password_encrypted',
        'supervisor_pin_hash',
        'supervisor_pin_encrypted',
        'role',
        'worker_type',
        'job_title',
        'team_name',
        'active_site_id',
        'default_shift_id',
        'is_active',
        'theme_mode',
    ];

    protected $hidden = [
        'password',
        'password_encrypted',
        'supervisor_pin_hash',
        'supervisor_pin_encrypted',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function activeSite(): BelongsTo
    {
        return $this->belongsTo(ProjectSite::class, 'active_site_id');
    }

    public function defaultShift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'default_shift_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(SiteAssignment::class, 'user_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'user_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(AttendanceRequest::class, 'user_id');
    }

    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles, true);
    }

    public function isHrOrAbove(): bool
    {
        return $this->hasRole(['hr', 'superadmin']);
    }

    public function isManagementOrHr(): bool
    {
        return $this->hasRole(['hr', 'director', 'superadmin']);
    }

    public function canUseKiosk(): bool
    {
        return $this->hasRole(['supervisor', 'hr', 'superadmin']);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo_path ? asset('storage/' . $this->photo_path) : null;
    }

    /**
     * Split display name into full name (primary) and trailing role/site label (secondary)
     * so portrait ID cards insert an explicit line break after the full name without mid-word cuts.
     *
     * @return array{primary: string, secondary: ?string}
     */
    public function splitCardName(): array
    {
        $clean = trim(preg_replace('/\s+/', ' ', (string) $this->name));
        if ($clean === '') {
            return ['primary' => '-', 'secondary' => null];
        }

        if (preg_match('/^(.+?)\s*(\([^()]+\))$/u', $clean, $m)) {
            return [
                'primary' => trim($m[1]),
                'secondary' => trim($m[2]),
            ];
        }

        if (preg_match('/^(.+?)\s+[-—|]\s+(.+)$/u', $clean, $m)) {
            return [
                'primary' => trim($m[1]),
                'secondary' => trim($m[2]),
            ];
        }

        return ['primary' => $clean, 'secondary' => null];
    }

    public function getDecryptedPasswordAttribute(): ?string
    {
        if (empty($this->password_encrypted)) {
            return null;
        }
        try {
            return Crypt::decryptString($this->password_encrypted);
        } catch (\Throwable) {
            return null;
        }
    }

    public function getDecryptedPinAttribute(): ?string
    {
        if (empty($this->supervisor_pin_encrypted)) {
            return null;
        }
        try {
            return Crypt::decryptString($this->supervisor_pin_encrypted);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Generate next sequential unique NIP specifically for worker role (WRK001, WRK002, ...).
     */
    public static function generateNextWorkerNip(): string
    {
        $existing = self::where('employee_number', 'like', 'WRK%')
            ->pluck('employee_number');

        $maxNum = 0;
        foreach ($existing as $nip) {
            if (preg_match('/^WRK(\d+)$/i', $nip, $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $next = $maxNum + 1;
        do {
            $candidate = sprintf('WRK%03d', $next);
            $next++;
        } while (self::where('employee_number', $candidate)->exists());

        return $candidate;
    }
}
