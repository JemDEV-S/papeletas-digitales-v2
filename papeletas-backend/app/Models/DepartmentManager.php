<?php

namespace App\Models;

use App\Enums\DepartmentManagerType;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepartmentManager extends Model
{
    use HasUuid;

    protected $fillable = [
        'uuid',
        'department_id',
        'user_id',
        'manager_type',
        'is_trust_position',
        'starts_at',
        'ends_at',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'manager_type' => DepartmentManagerType::class,
            'is_trust_position' => 'boolean',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
