<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnioSeeder extends Seeder
{
    public function run(): void
    {
        $anioActual = (int) date('Y');

        for ($anio = 2012; $anio <= $anioActual; $anio++) {
            DB::table('anios')->updateOrInsert(
                ['anio' => $anio],
                ['activo' => true, 'created_at' => now()]
            );
        }
    }
}
