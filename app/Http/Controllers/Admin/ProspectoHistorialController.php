<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Prospecto;
use App\Models\ProspectoHistorial;

class ProspectoHistorialController extends Controller
{
    public function store(Request $request, Prospecto $prospecto)
    {
        $request->validate([
            'tipo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        ProspectoHistorial::create([
            'prospecto_id' => $prospecto->id,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Registro agregado al historial.');
    }
}
