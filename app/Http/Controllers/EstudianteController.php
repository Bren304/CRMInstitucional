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
        $rol = auth()->user()->role->value;
        $programaId = auth()->user()->programa_id;
        $facultadId = auth()->user()->facultad_id;

        if(!$servicio->importar()){
            return back()->with('error', 'Error al obtener datos del API');
        }

        switch($rol){
            case 'admin':
                $estudiantes = Estudiante::with(['facultad', 'carrera'])->paginate(20);
                return view('estudiantes.index', compact('estudiantes'));

            case 'coordinacion':

                $estudiantes = Estudiante::with(['facultad', 'carrera'])
                ->whereHas('carrera', function ($query) use ($programaId) {
                    $query->where('programa_id', $programaId);
                })
                ->paginate(20);
                return view('estudiantes.index', compact('estudiantes'));
            
            case 'decanatura':
                $estudiantes = Estudiante::with(['facultad', 'carrera'])
                ->where('facultad_id', $facultadId)
                ->paginate(20);
                
                return view('estudiantes.index', compact('estudiantes'));

            case 'cae':
                $estudiantes = Estudiante::where('estado', 'activo')
                ->paginate(20);

                return view('estudiantes.index', compact('estudiantes'));
        }
    }

    public function show($id)
    {
        $estudiante = Estudiante::with(['facultad', 'carrera'])->findOrFail($id);

        return view('estudiantes.show', compact('estudiante'));
    }
}