<?php

namespace Database\Seeders;

use App\Enums\RoleSlug;
use App\Models\Department;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $roles = [
            ['name' => 'Empleado', 'slug' => RoleSlug::Empleado->value, 'description' => 'Usuario solicitante de papeletas.'],
            ['name' => 'Encargado', 'slug' => RoleSlug::Encargado->value, 'description' => 'Responsable de una o mas dependencias.'],
            ['name' => 'RRHH', 'slug' => RoleSlug::Rrhh->value, 'description' => 'Aprobador y operador de recursos humanos.'],
            ['name' => 'Administrador', 'slug' => RoleSlug::Admin->value, 'description' => 'Administrador del sistema.'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(
                ['slug' => $role['slug']],
                $role + ['is_active' => true],
            );
        }

        $rootDepartment = [
            'name' => 'Entidad',
            'short_name' => 'Entidad',
            'parent_id' => null,
            'level' => 0,
            'path' => '/1/',
            'is_active' => true,
        ];

        if (DB::getDriverName() === 'pgsql') {
            $rootDepartment['path_ltree'] = '1';
        }

        Department::query()->updateOrCreate(['code' => 'ENTIDAD'], $rootDepartment);
    }
}
