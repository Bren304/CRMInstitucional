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
        $estadoAnterior = $prospecto->estado_seguimiento;
        $estadoNuevo = $request->estado_seguimiento;

        $prospecto->estado_seguimiento = $request->estado_seguimiento;
        $prospecto->save();

        $prospecto->registrarHistorial(
            "El estado de seguimiento cambió de '$estadoAnterior' a '$estadoNuevo'.",
            'actualizacion_estado'
        );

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

        $original = $prospecto->replicate();

        $prospecto->update($validated);

        $originalCarreras = $prospecto->carreras->pluck('id')->toArray();
        $nuevasCarreras = $request->carreras;

        $prospecto->carreras()->sync($nuevasCarreras);

        // Cambio nombre
        if ($original->nombre_completo !== $prospecto->nombre_completo) {
            $prospecto->registrarHistorial(
                "Se actualizó el nombre de '{$original->nombre_completo}' a '{$prospecto->nombre_completo}'.",
                "actualizacion",
            );
        }

        // Cambio email
        if ($original->email !== $prospecto->email) {
            $prospecto->registrarHistorial(
                "Se cambió el correo de '{$original->email}' a '{$prospecto->email}'.",
                "actualizacion",
            );
        }

        // Cambio telefono
        if ($original->telefono !== $prospecto->telefono) {
            $prospecto->registrarHistorial(
                "Se actualizó el teléfono de '{$original->telefono}' a '{$prospecto->telefono}'.",
                "actualizacion",
            );
        }

        // Cambio facultad
        if ($original->facultad_id !== $prospecto->facultad_id) {
            $prospecto->registrarHistorial(
                "Se cambió la facultad seleccionada.",
                "actualizacion",
            );
        }

        // Cambio estado de seguimiento
        if ($original->estado_seguimiento !== $prospecto->estado_seguimiento) {
            $prospecto->registrarHistorial(
                "Se cambió el estado de seguimiento de '{$original->estado_seguimiento}' a '{$prospecto->estado_seguimiento}'.",
                "estado",
            );
        }

        // Cambio carreras de interes
        if ($originalCarreras != $nuevasCarreras) {
            $prospecto->registrarHistorial("Se actualizaron las carreras de interés.",
            "actualizacion",
            );
        }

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

    public function show(Prospecto $prospecto)
    {
        $prospecto->load('historial.user');

        return view('admin.prospectos.historial', compact('prospecto'));
    }
}
