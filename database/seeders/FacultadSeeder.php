<?php

namespace Database\Seeders;

use Illuminate\Database\seeder;
use Illuminate\Support\Facades\DB;

class FacultadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('facultades')->insert([
            [
                'nomfacu' => 'Facultad de Ciencias Naturales e Ingeniería',
                'descripcionfacu' => 'Facultad dedicada a las ciencias e ingenierías',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomfacu' => 'Facultad de Ciencias Socioeconómicas y Empresariales',
                'descripcionfacu' => 'Facultad dedicada a la formación de profesionales en economía y administración de empresas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
