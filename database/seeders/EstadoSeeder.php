<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstadoSeeder extends Seeder
{
    public function run()
    {
        DB::table('estados')->insert([
            [
                'nomest' => 'Activo',
                'descripcionest' => 'Registro activo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomest' => 'Inactivo',
                'descripcionest' => 'Registro inactivo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomest' => 'Aspirante',
                'descripcion' => 'Quiere estudiar en la institucion',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Matriculado',
                'descripcion' => 'Ha comenzado su vida academica',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Estudiante',
                'descripcion' => 'Estudia y es beneficiario de los servicios institucionales',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Egresado',
                'descripcion' => 'Ha terminado sus estudios en la institucion',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomest' => 'Graduado',
                'descripcionest' => 'Ha recibido su titulo en la institucion',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomest' => 'Retirado',
                'descripcionest' => 'Se ha retirado de la institucion',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
