<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    public function run()
    {
        DB::table('roles')->insert([
            [
                'nomrol' => 'Admin',
                'descripcionrol' => 'Usuario con acceso total al sistema',
                'fkest' => 1, // Activo
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomrol' => 'Estudiante',
                'descripcionrol' => 'Usuario con rol de estudiante',
                'fkest' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomrol' => 'Coordinador',
                'descripcionrol' => 'Usuario con rol de coordinador académico',
                'fkest' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
