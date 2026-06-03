<?php

namespace App\Enums;

enum SignatureStage: string
{
    case DepartmentManager = 'department_manager';
    case ParentDepartmentManager = 'parent_department_manager';
    case Hr = 'hr';
}
