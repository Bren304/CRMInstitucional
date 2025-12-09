<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Carrera;
use App\Models\Facultad;

class CarreraSeeder extends Seeder
{
    public function run(): void
    {
       // FACULTAD DE CIENCIAS SOCIOECONÓMICAS Y EMPRESARIALES

       // Tecnologías
        Carrera::create([
            'SNIES' => '17664',
            'nombre' => 'Tecnología en Entrenamiento Deportivo',
            'descripcion' => 'Programa tecnológico enfocado en la formación de entrenadores deportivos y profesionales del deporte.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 96,
            'facultad_id' => 1,
            'programa_id' => 1,
        ]);

        Carrera::create([
            'SNIES' => '17664',
            'nombre' => 'Tecnología en Manejo de la Información Contable',
            'descripcion' => 'Programa tecnológico enfocado en la gestión y manejo de la información contable y financiera.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 98,
            'facultad_id' => 1,
            'programa_id' => 2,
        ]);

        Carrera::create([
            'SNIES' => '106408',
            'nombre' => 'Tecnología en Gestión de la Moda',
            'descripcion' => 'Programa tecnológico enfocado en la gestión y administración de la industria de la moda.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 95,
            'facultad_id' => 1,
            'programa_id' => 3,
        ]);

        Carrera::create([
            'SNIES' => '109548',
            'nombre' => 'Tecnología en Gestión Bancaria y Financiera',
            'descripcion' => 'Programa tecnológico enfocado en la gestión y administración de entidades bancarias y financieras.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 98,
            'facultad_id' => 1,
            'programa_id' => 4,
        ]);

        Carrera::create([
            'SNIES' => '103073',
            'nombre' => 'Tecnología en Mercadeo y Gestión Comercial',
            'descripcion' => 'Programa tecnológico enfocado en el mercadeo y la gestión comercial de productos y servicios.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 104,
            'facultad_id' => 1,
            'programa_id' => 5,
        ]);

        Carrera::create([
            'SNIES' => '11007',
            'nombre' => 'Tecnología en Gestión Empresarial',
            'descripcion' => 'Programa tecnológico orientado a la gestión y administración de empresas.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 101,
            'facultad_id' => 1,
            'programa_id' => 6,
        ]);

        Carrera::create([
            'SNIES' => '10349',
            'nombre' => 'Tecnología en Gestión Agroindustrial',
            'descripcion' => 'Programa tecnológico enfocado en la gestión y administración de procesos agroindustriales.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 97,
            'facultad_id' => 1,
            'programa_id' => 7,
        ]);

       // Pregrado
        Carrera::create([
            'SNIES' => '110922',
            'nombre' => 'Profesional en Cultura Física y Deporte',
            'descripcion' => 'Profesional orientado a la formación en cultura física, deporte y actividad física para la salud.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 166,
            'facultad_id' => 1,
            'programa_id' => 1,
        ]);

        Carrera::create([
            'SNIES' => '90894',
            'nombre' => 'Contaduría Pública',
            'descripcion' => 'Formar profesionales en contaduría pública con sólidos conocimientos en normas contables, auditoría y tributación.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 166,
            'facultad_id' => 1,
            'programa_id' => 2,
        ]);

        Carrera::create([
            'SNIES' => '106407',
            'nombre' => 'Profesional en Diseño de Modas',
            'descripcion' => 'Programa de pregrado enfocado en la formación de profesionales en diseño, producción y comercialización de moda.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 162,
            'facultad_id' => 1,
            'programa_id' => 3,
        ]);

        Carrera::create([
            'SNIES' => '109549',
            'nombre' => 'Profesional en Administración Financiera',
            'descripcion' => 'Programa de pregrado enfocado en la formación de profesionales en administración y gestión financiera.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 167,
            'facultad_id' => 1,
            'programa_id' => 4,
        ]);

        Carrera::create([
            'SNIES' => '110617',
            'nombre' => 'Profesional en Mercadeo',
            'descripcion' => 'Programa de pregrado enfocado en la formación de profesionales en mercadeo y gestión comercial.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 173,
            'facultad_id' => 1,
            'programa_id' => 5,
        ]);

        Carrera::create([
            'SNIES' => '110923',
            'nombre' => 'Administración de Empresas',
            'descripcion' => 'Programa de pregrado enfocado en la formación de profesionales en administración y gestión empresarial.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 174,
            'facultad_id' => 1,
            'programa_id' => 6,
        ]);
        
       // FACULTAD DE CIENCIAS NATURALES E INGENIERÍA

        // Tecnologías
        Carrera::create([
            'SNIES' => '109017',
            'nombre' => 'Tecnología de Implementación de Sistemas Electrónicos Industriales',
            'descripcion' => 'Programa tecnológico enfocado en la implementación y mantenimiento de sistemas electrónicos en entornos industriales.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 96,
            'facultad_id' => 2,
            'programa_id' => 8,
        ]);

        Carrera::create([
            'SNIES' => '108284',
            'nombre' => 'Tecnología en Gestión de Sistemas de Telecomunicaciones',
            'descripcion' => 'Programa tecnológico orientado a la gestión y administración de sistemas de telecomunicaciones.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 99,
            'facultad_id' => 2,
            'programa_id' => 9,
        ]);

        Carrera::create([
            'SNIES' => '102378',
            'nombre' => 'Tecnología en Operación y Mantenimiento Electromecánico',
            'descripcion' => 'Programa tecnológico enfocado en la operación y mantenimiento de sistemas electromecánicos.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 107,
            'facultad_id' => 2,
            'programa_id' => 10,
        ]);

        Carrera::create([
            'SNIES' => '101724',
            'nombre' => 'Tecnología en Manejo de Recursos Ambientales',
            'descripcion' => 'Programa tecnológico enfocado en la gestión y manejo sostenible de los recursos ambientales.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 103,
            'facultad_id' => 2,
            'programa_id' => 11,
        ]);

        Carrera::create([
            'SNIES' => '101598',
            'nombre' => 'Tecnología en Instalación de Sistemas Eléctricos',
            'descripcion' => 'Programa tecnológico enfocado en la instalación y mantenimiento de sistemas eléctricos residenciales e industriales.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 92,
            'facultad_id' => 2,
            'programa_id' => 12,
        ]);

        Carrera::create([
            'SNIES' => '101597',
            'nombre' => 'Tecnología en Desarrollo de Sistemas Informáticos',
            'descripcion' => 'Programa tecnológico enfocado en el desarrollo de software y sistemas informáticos.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 108,
            'facultad_id' => 2,
            'programa_id' => 13,
        ]);

        Carrera::create([
            'SNIES' => '107256',
            'nombre' => 'Tecnología en Producción Industrial',
            'descripcion' => 'Programa tecnológico enfocado en la gestión y optimización de procesos de producción industrial.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 103,
            'facultad_id' => 2,
            'programa_id' => 14,
        ]);

        Carrera::create([
            'SNIES' => '109015',
            'nombre' => 'Tecnología en Levantamientos Topográficos',
            'descripcion' => 'Programa tecnológico enfocado en la realización de levantamientos topográficos y cartográficos.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 97,
            'facultad_id' => 2,
            'programa_id' => 15,
        ]);

        Carrera::create([
            'SNIES' => '111645',
            'nombre' => 'Tecnología en Logística del Transporte',
            'descripcion' => 'Programa tecnológico enfocado en la gestión logística y operativa del transporte de mercancías y personas.',
            'nivel' => 'Tecnología',
            'modalidad' => 'Presencial',
            'duracion' => 6,
            'creditos' => 84,
            'facultad_id' => 2,
            'programa_id' => 16,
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
            'facultad_id' => 2,
            'programa_id' => 8,
        ]);

        Carrera::create([
            'SNIES' => '53392',
            'nombre' => 'Ingeniería de Telecomunicaciones',
            'descripcion' => 'Programa de ingeniería enfocado en el diseño, desarrollo y gestión de sistemas de telecomunicaciones.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 170,
            'facultad_id' => 2,
            'programa_id' => 9,
        ]);

        Carrera::create([
            'SNIES' => '90937',
            'nombre' => 'Ingeniería en Electromecánica',
            'descripcion' => 'Programa de ingeniería enfocado en el diseño, desarrollo y mantenimiento de sistemas electromecánicos.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 179,
            'facultad_id' => 2,
            'programa_id' => 10,
        ]);

        Carrera::create([
            'SNIES' => '101707',
            'nombre' => 'Ingeniería Ambiental',
            'descripcion' => 'Programa de ingeniería enfocado en el diseño y aplicación de soluciones para la gestión ambiental y el desarrollo sostenible.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 172,
            'facultad_id' => 2,
            'programa_id' => 11,
        ]);

        Carrera::create([
            'SNIES' => '106412',
            'nombre' => 'Engeniería Eléctrica',
            'descripcion' => 'Programa de ingeniería enfocado en el diseño, desarrollo y gestión de sistemas eléctricos y energéticos.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 152,
            'facultad_id' => 2,
            'programa_id' => 12,
        ]);

        Carrera::create([
            'SNIES' => '101596',
            'nombre' => 'Ingeniería de Sistemas',
            'descripcion' => 'Programa de ingeniería enfocado en el diseño, desarrollo y gestión de sistemas de información y software.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 180,
            'facultad_id' => 2,
            'programa_id' => 13,
        ]);

        Carrera::create([
            'SNIES' => '107257',
            'nombre' => 'Ingeniería Industrial',
            'descripcion' => 'Programa de ingeniería enfocado en la optimización de procesos productivos y administrativos en organizaciones industriales.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 172,
            'facultad_id' => 2,
            'programa_id' => 14,
        ]);

        Carrera::create([
            'SNIES' => '109226',
            'nombre' => 'Ingeniería en Topografía',
            'descripcion' => 'Programa de ingeniería enfocado en la aplicación de técnicas y tecnologías para levantamientos topográficos y cartografía.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 167,
            'facultad_id' => 2,
            'programa_id' => 15,
        ]);

        Carrera::create([
            'SNIES' => '111646',
            'nombre' => 'Ingeniería en Sistemas de Transporte',
            'descripcion' => 'Programa de ingeniería enfocado en el diseño, gestión y optimización de sistemas de transporte y logística.',
            'nivel' => 'Pregrado',
            'modalidad' => 'Presencial',
            'duracion' => 4,
            'creditos' => 143,
            'facultad_id' => 2,
            'programa_id' => 16,
        ]);
    }
}
