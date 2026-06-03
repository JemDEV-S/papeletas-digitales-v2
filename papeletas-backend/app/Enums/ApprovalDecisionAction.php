<?php

namespace App\Enums;

enum ApprovalDecisionAction: string
{
    case Approved = 'approved';
    case Rejected = 'rejected';
    case SignatureStarted = 'signature_started';
    case SignatureCompleted = 'signature_completed';
    case Cancelled = 'cancelled';
}
