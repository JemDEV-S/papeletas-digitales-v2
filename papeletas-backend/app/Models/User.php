<?php

namespace App\Models;

use Database\Factories\UserFactory;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuid, Notifiable;

    protected $fillable = [
        'uuid',
        'dni',
        'first_name',
        'last_name',
        'name',
        'email',
        'password',
        'department_id',
        'role_id',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function managerAssignments(): HasMany
    {
        return $this->hasMany(DepartmentManager::class);
    }

    public function activeManagerAssignments(): HasMany
    {
        return $this->managerAssignments()->where('is_active', true);
    }

    public function permissionRequests(): HasMany
    {
        return $this->hasMany(PermissionRequest::class);
    }

    public function approvalsDecided(): HasMany
    {
        return $this->hasMany(Approval::class, 'decided_by');
    }

    public function hasRole(string $role): bool
    {
        return $this->role?->slug === $role;
    }

    public function hasTrustPosition(): bool
    {
        return $this->activeManagerAssignments()
            ->where('is_trust_position', true)
            ->exists();
    }

    public function canRequestPermission(): bool
    {
        return $this->is_active && ! $this->hasTrustPosition();
    }
}
