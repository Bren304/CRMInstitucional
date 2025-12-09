<?php

namespace App\Http\Controllers;

use App\Models\Preregistro;
use App\Models\Prospecto;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalInteresados = Preregistro::count();
        $prospectos = Prospecto::count();
        $interesadosPerdidos = Prospecto::where('estado', 'Perdido')->count();

        return view('admin\dashboard', compact(
            'totalInteresados',
            'prospectos',
            'interesadosPerdidos'
        ));
    }
}