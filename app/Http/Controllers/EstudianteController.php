<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Models\Estudiante;
use App\Models\Facultad;
use App\Models\Prospecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\ImportarEstudiantesService;

class EstudianteController extends Controller
{
    public function index(ImportarEstudiantesService $servicio)
    {
        if(!$servicio->importar()){
            return back()->with('error', 'Error al obtener datos del API');
        }

        $estudiantes = Estudiante::with(['facultad', 'carrera'])->paginate(20);

        return view('estudiantes.index', compact('estudiantes'));
    }

    public function show($id)
    {
        $estudiante = Estudiante::with(['facultad', 'carrera'])->findOrFail($id);

        return view('estudiantes.show', compact('estudiante'));
    }
}