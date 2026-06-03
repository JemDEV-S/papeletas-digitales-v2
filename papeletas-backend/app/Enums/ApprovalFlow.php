<?php

namespace App\Enums;

enum ApprovalFlow: string
{
    case DepartmentThenHr = 'department_then_hr';
    case HrOnly = 'hr_only';
    case DepartmentOnly = 'department_only';
    case DirectHrApproved = 'direct_hr_approved';
}
