<?php

namespace App\Enums;

enum ApprovalType: string
{
    case DepartmentManager = 'department_manager';
    case ParentDepartmentManager = 'parent_department_manager';
    case Hr = 'hr';
    case HrDirect = 'hr_direct';
}
