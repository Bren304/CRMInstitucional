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
        $servicio->importar();

        $totalInteresados = Preregistro::count();
        $prospectos = Prospecto::where('estado', '!=', 'Perdido')->count();
        $interesadosPerdidos = Prospecto::where('estado', 'Perdido')->count();
        $estudiantesActivos = Estudiante::where('estado', 'activo')->count();

        return view('admin\dashboard', compact(
            'totalInteresados',
            'prospectos',
            'interesadosPerdidos',
            'estudiantesActivos'
        ));
    }
}