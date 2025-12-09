<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Programa;

class ProgramaSeeder extends Seeder
{

    public function run(): void
    {
        // 1
        Programa::create(['nombre' => 'Programa de Cultura Física y Deporte',
        'descripcion' => 'Programa dedicado a la formación en actividades físicas, deportivas y recreativas.']);

        //2
        Programa::create(['nombre' => 'Programa de Contadoría Pública',
        'descripcion' => 'Programa enfocado en la formación de profesionales en contabilidad, auditoría y finanzas.']);

        // 3
        Programa::create(['nombre' => 'Programa de Diseño de modas',
        'descripcion' => 'Programa orientado a la formación en diseño, confección y comercialización de moda.']);

        // 4
        Programa::create(['nombre' => 'Programa de Administración Financiera',
        'descripcion' => 'Programa centrado en la formación en gestión financiera, inversiones y mercados financieros.']);

        // 5
        Programa::create(['nombre' => 'Programa de Mercadeo',
        'descripcion' => 'Programa dedicado a la formación en estrategias de mercadeo, publicidad y ventas.']);

        // 6
        Programa::create(['nombre' => 'Programa de Administración de Empresas',
        'descripcion' => 'Programa enfocado en la formación en gestión empresarial, liderazgo y emprendimiento.']);

        // 7
        Programa::create(['nombre' => 'Programa de Agroinductria',
        'descripcion' => 'Programa orientado a la formación en producción, procesamiento y comercialización de productos agroindustriales.']);

        // 8
        Programa::create(['nombre' => 'Programa de Electrónica',
        'descripcion' => 'Programa dedicado a la formación en diseño, desarrollo y mantenimiento de sistemas electrónicos.']);

        // 9
        Programa::create(['nombre' => 'Programa de Telecomunicaciones',
        'descripcion' => 'Programa enfocado en la formación en tecnologías de la información y comunicación, redes y sistemas de telecomunicaciones.']);

        // 10
        Programa::create(['nombre' => 'Programa de Electromecánica',
        'descripcion' => 'Programa orientado a la formación en diseño, fabricación y mantenimiento de sistemas electromecánicos.']);

        // 11
        Programa::create(['nombre' => 'Programa de Ambiental',
        'descripcion' => 'Programa centrado en la formación en gestión ambiental, conservación y desarrollo sostenible.']);

        // 12
        Programa::create(['nombre' => 'Programa de Electricidad',
        'descripcion' => 'Programa dedicado a la formación en generación, distribución y mantenimiento de sistemas eléctricos.']);

        // 13
        Programa::create(['nombre' => 'Programa de Sistemas',
        'descripcion' => 'Programa orientado a la formación en desarrollo de software, bases de datos y redes de computadoras.']);

        // 14
        Programa::create(['nombre' => 'Programa de Industrial',
        'descripcion' => 'Programa orientado a la formación en diseño, confección y comercialización de moda.']);

        // 15
        Programa::create(['nombre' => 'Programa de Topografía',
        'descripcion' => 'Programa dedicado a la formación en medición, cartografía y gestión del terrenos.']);

        // 16
        Programa::create(['nombre' => 'Programa de Sistemas de Transporte',
        'descripcion' => 'Programa enfocado en la formación en planificación, gestión y operación de sistemas de transporte.']);
    }
}
