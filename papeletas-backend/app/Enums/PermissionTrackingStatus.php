<?php

namespace App\Enums;

enum PermissionTrackingStatus: string
{
    case PendingDeparture = 'pending_departure';
    case Out = 'out';
    case Returned = 'returned';
    case Overdue = 'overdue';
    case AutoClosed = 'auto_closed';
    case Cancelled = 'cancelled';
}
