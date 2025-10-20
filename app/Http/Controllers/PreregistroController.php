<?php

namespace App\Http\Controllers;

use App\Models\Preregistro;
use Illuminate\Http\Request;
use App\Models\Facultad;

class PreregistroController extends Controller
{
    public function index()
    {
        $preregistros = Preregistro::with('carrera')->get();
        return response()->json($preregistros);
    }

    public function create()
    {
        $facultades = Facultad::all();
        return view('preregistros.create', compact('facultades'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'email' => 'required|email|unique:preregistros,email',
            'telefono' => 'nullable|string|max:20',
            'programa_interes' => 'nullable|exists:carreras,SNIES',
            'campana_marketing' => 'nullable|string|max:50',
        ]);

        // Opcional: añade fecha si quieres forzarla aquí
        if (empty($validated['fecha_preregistro'])) {
            $validated['fecha_preregistro'] = now()->toDateString();
        }

        try {
            Preregistro::create($validated);
        } catch (\Exception $e) {
            \Log::error('Error guardando prerregistro: '.$e->getMessage(), ['validated' => $validated]);
            return redirect()->back()->withInput()->withErrors('Ocurrió un error al guardar. Contacte al administrador.');
        }

        return redirect()->back()->with('success', '¡Prerregistro enviado correctamente!');
    }

    public function show($id)
    {
        $preregistro = Preregistro::with('carrera')->findOrFail($id);
        return response()->json($preregistro);
    }

    public function update(Request $request, $id)
    {
        $preregistro = Preregistro::findOrFail($id);
        $preregistro->update($request->all());
        return response()->json($preregistro);
    }

    public function destroy($id)
    {
        Preregistro::destroy($id);
        return response()->json(['message' => 'Preregistro eliminado correctamente']);
    }
}
