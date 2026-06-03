<?php

namespace App\Models;

use App\Enums\FirstInstanceStrategy;
use App\Enums\PermissionRequestStatus;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PermissionRequest extends Model
{
    use HasUuid;

    protected $fillable = [
        'uuid',
        'request_number',
        'user_id',
        'department_id',
        'permission_type_id',
        'permission_date',
        'reason',
        'status',
        'first_instance_strategy',
        'current_approval_step',
        'submitted_at',
        'approved_at',
        'rejected_at',
        'cancelled_at',
        'created_by',
        'approved_directly_by_hr',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'permission_date' => 'date',
            'status' => PermissionRequestStatus::class,
            'first_instance_strategy' => FirstInstanceStrategy::class,
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'approved_directly_by_hr' => 'boolean',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function permissionType(): BelongsTo
    {
        return $this->belongsTo(PermissionType::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PermissionDocument::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class);
    }

    public function tracking(): HasOne
    {
        return $this->hasOne(PermissionTracking::class);
    }
}
