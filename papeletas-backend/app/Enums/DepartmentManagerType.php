<?php

namespace App\Enums;

enum DepartmentManagerType: string
{
    case Principal = 'principal';
    case Suplente = 'suplente';
    case Encargado = 'encargado';
}
