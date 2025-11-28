<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Models\Estudiante;
use App\Models\Facultad;
use App\Models\Prospecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EstudianteController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::with(['facultad', 'carrera'])->paginate(20);

        return view('estudiantes.index', compact('estudiantes'));
    }

    public function importarDesdeJson()
    {
        $path = storage_path('app/estudiantes.json');

        if (!file_exists($path)) {
            return back()->with('error', 'El archivo JSON no existe.');
        }

        $data = json_decode(file_get_contents($path), true);

        foreach ($data as $item) {

            // Buscar facultad por nombre
            $facultad = Facultad::where('nombre', $item['facultad'])->first();

            // Buscar carrera por nombre
            $carrera = Carrera::where('nombre', $item['carrera'])->first();

            // Relacionar un estudiante con un prospecto
            $prospecto = Prospecto::where('dni', $item['dni'])->first();

            // Crear o actualizar estudiante
            Estudiante::updateOrCreate(
                ['codigo_estudiante' => $item['matricula']], // campo único
                [
                    'dni' => $item['dni'],
                    'nombre_completo' => $item['nombre'],
                    'email' => $item['email'],
                    'telefono' => $item['telefono'] ?? null,

                    // Convertidos a IDs
                    'facultad_id' => $facultad->id ?? null,
                    'carrera_id' => $carrera->id ?? null,

                    'semestre_actual' => $item['semestre'],
                    'promedio_semestre' => $item['promedio_semestre'],
                    'promedio_general' => $item['promedio_general'],
                    'estado' => $item['estatus'],
                ]
            );
        }

        return back()->with('success', 'Estudiantes importados correctamente.');
    }

    public function show($id)
    {
        $estudiante = Estudiante::with(['facultad', 'carrera'])->findOrFail($id);

        return view('estudiantes.show', compact('estudiante'));
    }
}