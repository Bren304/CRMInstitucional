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
                'nomrol' => 'Aspirante',
                'descripcionrol' => 'Solo envía el formulario inicial',
                'fkest' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomrol' => 'Estudiante',
                'descripcionrol' => 'Llena toda su información en la plataforma',
                'fkest' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomrol' => 'Coordinador',
                'descripcionrol' => 'Puede ver información de estudiantes y aspirantes del programa',
                'fkest' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomrol' => 'Decano',
                'descripcionrol' => 'Ve la información de estudiantes y aspirantes de la facultad',
                'fkest' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomrol' => 'Rector',
                'descripcionrol' => 'Ve la información de estudiantes y aspirantes de la institución',
                'fkest' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
