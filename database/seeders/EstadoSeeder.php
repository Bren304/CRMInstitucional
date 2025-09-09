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
                'nombre' => 'Activo',
                'descripcion' => 'Registro activo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Inactivo',
                'descripcion' => 'Registro inactivo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
