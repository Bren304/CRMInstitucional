<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Carrera;
use App\Models\Facultad;

class CarreraSeeder extends Seeder
{
    public function run(): void
    {
        // Tecnologías
        Carrera::create([
            'SNIES' => '101597',
            'nombre' => 'Tecnología en Desarrollo de Sistemas Informáticos',
            'descripcion' => 'Programa tecnológico enfocado en el desarrollo de software y sistemas informáticos.',
            'nivel' => 'Tecnológico',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 108,
            'valor_semestre' => 281362789,
            'valor_matricula' => 1.5,
            'facultad_id' => 1,
        ]);

        Carrera::create([
            'SNIES' => '108284',
            'nombre' => 'Tecnología en Gestion de Sistemas de Telecomunicaciones',
            'descripcion' => 'Programa tecnológico orientado a la gestión y administración de sistemas de telecomunicaciones.',
            'nivel' => 'Tecnológico',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 99,
            'valor_semestre' => 1362789,
            'valor_matricula' => 1.5,
            'facultad_id' => 1,
        ]);

        Carrera::create([
            'SNIES' => '11007',
            'nombre' => 'Tecnología en Gestión Empresarial',
            'descripcion' => 'Programa tecnológico orientado a la gestión y administración de empresas.',
            'nivel' => 'Tecnológico',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 101,
            'valor_semestre' => 281362789,
            'valor_matricula' => 1.5,
            'facultad_id' => 2,
        ]);

        // Pregrados
        Carrera::create([
            'SNIES' => '53390',
            'nombre' => 'Ingeniería Electrónica',
            'descripcion' => 'Programa de ingeniería enfocado en el diseño, desarrollo y aplicación de sistemas electrónicos.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 173,
            'valor_semestre' => 281362789,
            'valor_matricula' => 2,
            'facultad_id' => 1,
        ]);

        Carrera::create([
            'SNIES' => '53392',
            'nombre' => 'Ingeniería de Telecomunicaciones',
            'descripcion' => 'Programa de ingeniería enfocado en el diseño, desarrollo y gestión de sistemas de telecomunicaciones.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 170,
            'valor_semestre' => 1817052,
            'valor_matricula' => 2,
            'facultad_id' => 1,
        ]);

        Carrera::create([
            'SNIES' => '101596',
            'nombre' => 'Ingeniería de Sistemas',
            'descripcion' => 'Programa de ingeniería enfocado en el diseño, desarrollo y gestión de sistemas de información y software.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 180,
            'valor_semestre' => 1817052,
            'valor_matricula' => 2,
            'facultad_id' => 1,
        ]);

        Carrera::create([
            'SNIES' => '53456',
            'nombre' => 'Administración de Empresas',
            'descripcion' => 'Programa de pregrado enfocado en la formación de profesionales en administración y gestión empresarial.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 174,
            'valor_semestre' => 1817052,
            'valor_matricula' => 2,
            'facultad_id' => 2,
        ]);
    }
}
