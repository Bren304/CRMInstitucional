<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prospecto;
use App\Models\Facultad;
use App\Models\Carrera;
use Illuminate\Http\Request;

class ProspectoController extends Controller
{
    public function index()
    {
        $prospectos = Prospecto::latest()->paginate(10);
        return view('admin.prospectos.index', compact('prospectos'));
    }

    public function actualizarEstadoSeguimiento(Request $request, $id)
    {
        $request->validate([
            'estado_seguimiento' => 'required|string|in:Confirmado,Después,Cancelado,Perdido',
        ]);

        $prospecto = Prospecto::findOrFail($id);
        $prospecto->estado_seguimiento = $request->estado_seguimiento;
        $prospecto->save();

        return redirect()->back()->with('success', 'El estado del prospecto fue actualizado correctamente.');
    }

    public function edit($id)
    {
        $prospecto = Prospecto::findOrFail($id);
        $carreras = Carrera::all();
        $facultades = Facultad::all();

        $carrerasSeleccionadas = $prospecto->carreras->pluck('id')->toArray();

        return view('admin.prospectos.edit', compact(
            'prospecto',
            'carreras',
            'facultades',
            'carrerasSeleccionadas'
        ));
    }

    public function update(Request $request, $id)
    {
        $prospecto = Prospecto::findOrFail($id);

        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'email' => 'required|email',
            'telefono' => 'required|string|max:50',
            'facultad_id' => 'required|exists:facultades,id',
            'estado_seguimiento' => 'required|string|in:Nuevo,Confirmado,Después,Cancelado,Perdido',
            'carreras' => 'required|array',
            'carreras.*' => 'exists:carreras,id',
        ]);

        // Actualizar prospecto
        $prospecto->update($validated);

        // Actualizar relaciones many-to-many
        $prospecto->carreras()->sync($request->carreras);

        return redirect()
            ->route('admin.prospectos.index')
            ->with('success', 'Prospecto actualizado correctamente.');
    }

    public function marcarPerdido($id)
    {
        $prospecto = Prospecto::findOrFail($id);

        $prospecto->estado = 0;
        $prospecto->estado_seguimiento = 'Perdido';
        $prospecto->save();

        return redirect()->back()
            ->with('success', 'El prospecto fue marcado como perdido.');
    }
}
