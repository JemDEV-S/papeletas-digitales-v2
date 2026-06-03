<?php

namespace App\Enums;

enum AccessEventProcessingStatus: string
{
    case Pending = 'pending';
    case Processed = 'processed';
    case WithoutPermission = 'without_permission';
    case Ignored = 'ignored';
    case Error = 'error';
}
