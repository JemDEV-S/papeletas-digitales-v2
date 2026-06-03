<?php

namespace App\Enums;

enum TrackingSource: string
{
    case Manual = 'manual';
    case Zkteco = 'zkteco';
    case System = 'system';
}
