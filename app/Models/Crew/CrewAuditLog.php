<?php

namespace App\Models\Crew;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrewAuditLog extends Model
{
    protected $table = 'crew_audit_logs';

    public $timestamps = false;

    protected $fillable = [
        'actor_id',
        'action',
        'target_type',
        'target_id',
        'payload_json',
        'ip_address',
        'created_at',
    ];

    protected $casts = [
        'payload_json' => 'array',
        'created_at' => 'datetime',
    ];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(CrewUser::class, 'actor_id');
    }

    public static function record(?int $actorId, string $action, ?string $targetType = null, ?int $targetId = null, array $payload = []): void
    {
        self::create([
            'actor_id' => $actorId,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'payload_json' => $payload,
            'ip_address' => request()?->ip(),
            'created_at' => now(),
        ]);
    }
}
