<?php

namespace App\Enums;

enum PermissionRequestStatus: string
{
    case Draft = 'draft';
    case PendingDepartment = 'pending_department';
    case PendingParentDepartment = 'pending_parent_department';
    case PendingHr = 'pending_hr';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
    case Expired = 'expired';
}
