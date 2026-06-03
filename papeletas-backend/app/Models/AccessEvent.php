<?php

namespace App\Models;

use App\Enums\AccessEventProcessingStatus;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessEvent extends Model
{
    use HasUuid;

    public const UPDATED_AT = null;

    protected $fillable = [
        'uuid',
        'agent_id',
        'employee_dni',
        'event_type',
        'event_datetime',
        'zkteco_event_id',
        'raw_payload',
        'processing_status',
        'processing_message',
        'permission_tracking_id',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'event_datetime' => 'datetime',
            'raw_payload' => 'array',
            'processing_status' => AccessEventProcessingStatus::class,
            'processed_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function permissionTracking(): BelongsTo
    {
        return $this->belongsTo(PermissionTracking::class);
    }
}
