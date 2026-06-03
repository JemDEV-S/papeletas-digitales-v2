<?php

namespace App\Models;

use App\Enums\SignatureStage;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitalSignature extends Model
{
    use HasUuid;

    protected $fillable = [
        'uuid',
        'permission_request_id',
        'approval_id',
        'user_id',
        'provider',
        'signature_stage',
        'certificate_serial',
        'signature_hash',
        'document_hash',
        'document_path',
        'signed_at',
        'is_valid',
        'validation_status',
        'certificate_data',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'signature_stage' => SignatureStage::class,
            'signed_at' => 'datetime',
            'is_valid' => 'boolean',
            'certificate_data' => 'array',
            'metadata' => 'array',
        ];
    }

    public function permissionRequest(): BelongsTo
    {
        return $this->belongsTo(PermissionRequest::class);
    }

    public function approval(): BelongsTo
    {
        return $this->belongsTo(Approval::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
