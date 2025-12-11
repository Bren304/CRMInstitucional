<?php

namespace App\Services;

use App\Models\Estudiante;
use App\Models\Facultad;
use App\Models\Carrera;
use App\Models\Prospecto;
use Illuminate\Support\Facades\Http;

class ImportarEstudiantesService
{
    public function importar()
    {
        $response = Http::get(url('/api/estudiantes'));

        if ($response->failed()) {
            return false;
        }

        $data = $response->json();

        foreach ($data as $item) {

            $facultad = Facultad::where('nombre', $item['facultad'])->first();
            $carrera = Carrera::where('nombre', $item['carrera'])->first();
            $prospecto = Prospecto::where('dni', $item['dni'])->first();

            Estudiante::updateOrCreate(
                ['matricula' => $item['matricula']],
                [
                    'dni' => $item['dni'],
                    'nombre_completo' => $item['nombre'],
                    'email' => $item['email'],
                    'telefono' => $item['telefono'] ?? null,
                    'facultad_id' => $facultad->id ?? null,
                    'carrera_id' => $carrera->id ?? null,
                    'semestre_actual' => $item['semestre'],
                    'promedio_semestre' => $item['promedio_semestre'],
                    'promedio_general' => $item['promedio_general'],
                    'graduado' => $item['graduado'],
                    'estado' => $item['estatus'],
                ]
            );
        }

        return true;
    }
}
