<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prospecto;
use Illuminate\Http\Request;

class ProspectoController extends Controller
{
    public function index()
    {
        $prospectos = Prospecto::latest()->paginate(10);
        return view('admin.prospectos.index', compact('prospectos'));
    }

    public function actualizarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|string|in:Confirmado,Después,Cancelado,Perdido',
        ]);

        $prospecto = Prospecto::findOrFail($id);
        $prospecto->estado = $request->estado;
        $prospecto->save();

        return redirect()->back()->with('success', 'El estado del prospecto fue actualizado correctamente.');
    }
}
