<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarreraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('carreras')->insert([
            [
                'nomcar' => 'Tecnología en Desarrollo de Sistemas Informáticos',
                'descripcioncar' => 'Carrera técnica enfocada en el desarrollo de software y aplicaciones',
                'sines' => '101597',
                'duracion' => 6,
                'fkfacu' => 1, // FCNI
                'fkest' => 1, // Activo
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomcar' => 'Ingeniería de Sistemas',
                'descripcioncar' => 'Carrera enfocada en el desarrollo de software y sistemas informáticos',
                'sines' => '101596',
                'duracion' => 4,
                'fkfacu' => 1, // FCNI
                'fkest' => 1, // Activo
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomcar' => 'Tecnología en Gestión Empresarial',
                'descripcioncar' => 'Carrera enfocada en la gestión y administración de negocios',
                'sines' => '11007',
                'duracion' => 4,
                'fkfacu' => 2, // FCSE
                'fkest' => 1, // Activo
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomcar' => 'Administración de Empresas',
                'descripcioncar' => 'Carrera enfocada en la contabilidad y finanzas empresariales',
                'sines' => '53456',
                'duracion' => 4,
                'fkfacu' => 2, // FCSE
                'fkest' => 1, // Activo
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
