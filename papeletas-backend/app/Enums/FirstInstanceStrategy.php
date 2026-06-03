<?php

namespace App\Enums;

enum FirstInstanceStrategy: string
{
    case DirectDepartment = 'direct_department';
    case ParentDepartment = 'parent_department';
    case HrDirect = 'hr_direct';
}
