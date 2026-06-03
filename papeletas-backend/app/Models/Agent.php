<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agent extends Model
{
    use HasUuid;

    protected $fillable = [
        'uuid',
        'name',
        'serial_number',
        'model',
        'location',
        'agent_type',
        'ip_address',
        'is_active',
        'last_heartbeat_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_heartbeat_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(AgentToken::class);
    }

    public function accessEvents(): HasMany
    {
        return $this->hasMany(AccessEvent::class);
    }
}
