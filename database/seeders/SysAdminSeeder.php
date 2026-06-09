<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SysAdminSeeder extends Seeder
{
    public function run(): void
    {
        $rolId = DB::table('roles')->where('nombre', 'sysadminact')->value('id');

        $userId = DB::table('users')->insertGetId([
            'nombre'           => 'Administrador',
            'apellido_paterno' => 'Sistema',
            'apellido_materno' => null,
            'email'            => 'sysadmin@sisactivitis.local',
            'password'         => Hash::make('Admin123!'),
            'rol_id'           => $rolId,
            'jefe_id'          => null,
            'activo'           => true,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        // Fila reflexiva en closure table (nodo apunta a sí mismo, depth=0)
        DB::table('user_hierarchy')->insert([
            'ancestor_id'   => $userId,
            'descendant_id' => $userId,
            'depth'         => 0,
        ]);

        $this->command->info("sysadminact creado: sysadmin@sisactivitis.local / Admin123!");
    }
}
