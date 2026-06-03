<?php

namespace App\Enums;

enum DocumentPolicy: string
{
    case None = 'none';
    case Recommended = 'recommended';
    case RequiredBeforeSubmit = 'required_before_submit';
    case RequiredBeforeHrApproval = 'required_before_hr_approval';
}
