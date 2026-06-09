<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nombre' => 'sysadminact',  'display_name' => 'Administrador del Sistema', 'nivel' => 0, 'puede_registrar_actividades' => false],
            ['nombre' => 'director',     'display_name' => 'Director',                  'nivel' => 1, 'puede_registrar_actividades' => false],
            ['nombre' => 'coordinador',  'display_name' => 'Coordinador',               'nivel' => 2, 'puede_registrar_actividades' => false],
            ['nombre' => 'subdirector',  'display_name' => 'Subdirector',               'nivel' => 3, 'puede_registrar_actividades' => false],
            ['nombre' => 'jefe',         'display_name' => 'Jefe / Líder de Proyecto',  'nivel' => 4, 'puede_registrar_actividades' => true],
            ['nombre' => 'operativo',    'display_name' => 'Operativo',                 'nivel' => 5, 'puede_registrar_actividades' => true],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['nombre' => $role['nombre']],
                array_merge($role, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
