<?php

namespace App\Http\Controllers;

use App\Models\Preregistro;
use App\Models\Prospecto;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use App\Services\ImportarEstudiantesService;

class DashboardController extends Controller
{
    public function index(ImportarEstudiantesService $servicio)
    {
        $rol = auth()->user()->role->value;
        $programaId = auth()->user()->programa_id;
        $facultadId = auth()->user()->facultad_id;


        $servicio->importar();

        switch($rol){
            case 'admin':
                $totalInteresados = Preregistro::count();
                $prospectos = Prospecto::where('estado', '!=', 'Perdido')->count();
                $interesadosPerdidos = Prospecto::where('estado', 'Perdido')->count();

                return view("$rol.dashboard", compact(
                    'totalInteresados',
                    'prospectos',
                    'interesadosPerdidos',
                ));

            case 'coordinacion':
                $prospectos = Prospecto::where('estado', '!=', 'Perdido')
                ->whereHas('carreras', function ($query) use ($programaId) {
                    $query->where('programa_id', $programaId);
                })
                ->count();

                $graduados = Estudiante::where('graduado', 1)
                    ->whereHas('carrera', function ($query) use ($programaId) {
                        $query->where('programa_id', $programaId);
                    })
                    ->count();

                $estudiantesActivos = Estudiante::where('estado', 'activo')
                    ->whereHas('carrera', function ($query) use ($programaId) {
                        $query->where('programa_id', $programaId);
                    })
                    ->count();

                return view("$rol.dashboard", compact(
                    'prospectos',
                    'estudiantesActivos',
                    'graduados'
                ));

            case 'decanatura':
                $prospectos = Prospecto::where('estado', '!=', 'Perdido')
                ->where('facultad_id', $facultadId)
                ->count();

                $graduados = Estudiante::where('graduado', 1)
                    ->where('facultad_id', $facultadId)
                    ->count();

                $estudiantesActivos = Estudiante::where('estado', 'activo')
                    ->where('facultad_id', $facultadId)
                    ->count();

                return view("$rol.dashboard", compact(
                    'prospectos',
                    'estudiantesActivos',
                    'graduados'
                ));

            case 'cae':
                $totalEstudiantes = Estudiante::where('estado', 'activo')
                    ->count();

                $estudiantesEnPeligro = Estudiante::where('promedio_semestre', '<=', 3.0)
                    ->count();

                $estudiantesEnAlerta = Estudiante::where('promedio_semestre', '<=', 3.5)
                    ->count();

                return view("$rol.dashboard", compact(
                    'totalEstudiantes',
                    'estudiantesEnPeligro',
                    'estudiantesEnAlerta',
                ));

            case 'invitado':
                return view("$rol.dashboard");
        }
    }
}