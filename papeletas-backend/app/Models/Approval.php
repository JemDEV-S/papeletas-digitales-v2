<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use App\Enums\ApprovalType;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Approval extends Model
{
    use HasUuid;

    protected $fillable = [
        'uuid',
        'permission_request_id',
        'step',
        'approval_type',
        'target_department_id',
        'target_role',
        'status',
        'decided_by',
        'comments',
        'decided_at',
        'requires_signature',
        'signature_completed_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'step' => 'integer',
            'approval_type' => ApprovalType::class,
            'status' => ApprovalStatus::class,
            'decided_at' => 'datetime',
            'requires_signature' => 'boolean',
            'signature_completed_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function permissionRequest(): BelongsTo
    {
        return $this->belongsTo(PermissionRequest::class);
    }

    public function targetDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'target_department_id');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function decisions(): HasMany
    {
        return $this->hasMany(ApprovalDecision::class);
    }

    public function digitalSignature(): HasOne
    {
        return $this->hasOne(DigitalSignature::class);
    }
}
