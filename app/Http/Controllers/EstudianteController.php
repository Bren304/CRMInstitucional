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
        $this->importarDesdeJson();
        $estudiantes = Estudiante::with(['facultad', 'carrera'])->paginate(20);

        return view('estudiantes.index', compact('estudiantes'));
    }

    public function obtenerDesdeApiLocal()
    {
        $response = Http::get(url('/estudiantes-json')); // simula API externa

        if ($response->failed()) {
            return back()->with('error', 'No se pudo obtener el JSON.');
        }

        return $response->json();
    }

    public function importarDesdeJson()
    {
        $data = $this->obtenerDesdeApiLocal();

        foreach ($data as $item) {

            // Buscar facultad por nombre
            $facultad = Facultad::where('nombre', $item['facultad'])->first();

            // Buscar carrera por nombre
            $carrera = Carrera::where('nombre', $item['carrera'])->first();

            // Relacionar un estudiante con un prospecto
            $prospecto = Prospecto::where('dni', $item['dni'])->first();

            // Crear o actualizar estudiante
            Estudiante::updateOrCreate(
                ['matricula' => $item['matricula']],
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