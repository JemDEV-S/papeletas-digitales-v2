<?php

namespace App\Enums;

enum RoleSlug: string
{
    case Empleado = 'empleado';
    case Encargado = 'encargado';
    case Rrhh = 'rrhh';
    case Admin = 'admin';
}
