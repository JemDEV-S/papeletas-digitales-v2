<?php

namespace App\Models;

use App\Enums\ApprovalFlow;
use App\Enums\DocumentPolicy;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermissionType extends Model
{
    use HasUuid;

    protected $fillable = [
        'uuid',
        'code',
        'name',
        'description',
        'with_pay',
        'document_policy',
        'approval_flow',
        'rules',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'with_pay' => 'boolean',
            'document_policy' => DocumentPolicy::class,
            'approval_flow' => ApprovalFlow::class,
            'rules' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function permissionRequests(): HasMany
    {
        return $this->hasMany(PermissionRequest::class);
    }
}
