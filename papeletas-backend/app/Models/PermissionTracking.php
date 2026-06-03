<?php

namespace App\Models;

use App\Enums\PermissionTrackingStatus;
use App\Enums\TrackingSource;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermissionTracking extends Model
{
    use HasUuid;

    protected $fillable = [
        'uuid',
        'permission_request_id',
        'employee_dni',
        'permission_date',
        'status',
        'departure_datetime',
        'return_datetime',
        'actual_minutes_used',
        'departure_source',
        'return_source',
        'registered_by_user_id',
        'departure_agent_id',
        'return_agent_id',
        'auto_closed_at',
        'auto_close_reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'permission_date' => 'date',
            'status' => PermissionTrackingStatus::class,
            'departure_datetime' => 'datetime',
            'return_datetime' => 'datetime',
            'actual_minutes_used' => 'integer',
            'departure_source' => TrackingSource::class,
            'return_source' => TrackingSource::class,
            'auto_closed_at' => 'datetime',
        ];
    }

    public function permissionRequest(): BelongsTo
    {
        return $this->belongsTo(PermissionRequest::class);
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by_user_id');
    }

    public function departureAgent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'departure_agent_id');
    }

    public function returnAgent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'return_agent_id');
    }

    public function accessEvents(): HasMany
    {
        return $this->hasMany(AccessEvent::class);
    }
}
