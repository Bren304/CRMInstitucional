<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Facultad;

class FacultadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Facultad::create(['nombre' => 'Facultad de Ciencias Socioeconónimcas y Empresariales',
        'descripcion' => 'Facultad enfocada en la formación en ciencias sociales, economía y administración de empresas.']);
        Facultad::create(['nombre' => 'Facultad de Ciencias Naturales e Ingeniería',
        'descripcion' => 'Facultad dedicada a la formación en ciencias naturales, ingeniería y tecnología.']);
    }
}
