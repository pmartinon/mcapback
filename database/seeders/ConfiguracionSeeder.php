<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfiguracionSeeder extends Seeder
{
    public function run(): void
    {
        $configs = [
            ['clave' => 'hora_inicio_laboral',   'valor' => '09:00', 'descripcion' => 'Inicio de jornada laboral'],
            ['clave' => 'hora_fin_laboral',       'valor' => '19:00', 'descripcion' => 'Fin de jornada laboral'],
            ['clave' => 'seq_evidencia_formato',  'valor' => '{usuario}_{fecha}_{seq}', 'descripcion' => 'Patrón de nombre para archivos de evidencia'],
            ['clave' => 'max_evidencias_word',    'valor' => '2', 'descripcion' => 'Máximo de evidencias por agrupación en documento Word'],
        ];

        foreach ($configs as $config) {
            DB::table('configuracion_sistema')->updateOrInsert(
                ['clave' => $config['clave']],
                array_merge($config, ['updated_at' => now()])
            );
        }
    }
}
