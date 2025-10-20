<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    public function index()
    {
        $carreras = Carrera::with('facultad')->get();
        return response()->json($carreras);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'SNIES' => 'required|string|unique:carreras,SNIES',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'nivel' => 'required|in:Pregrado,Tecnológico',
            'modalidad' => 'required|string',
            'duracion' => 'required|integer|min:1',
            'creditos' => 'required|integer|min:1',
            'valor_semestre' => 'required|numeric|min:0',
            'valor_matricula' => 'required|numeric|min:0',
            'facultad_id' => 'required|exists:facultades,id',
        ]);

        $carrera = Carrera::create($validated);
        return response()->json($carrera, 201);
    }

    public function show($SNIES)
    {
        $carrera = Carrera::with('facultad')->findOrFail($SNIES);
        return response()->json($carrera);
    }

    public function update(Request $request, $SNIES)
    {
        $carrera = Carrera::findOrFail($SNIES);
        $carrera->update($request->all());
        return response()->json($carrera);
    }

    public function destroy($SNIES)
    {
        Carrera::destroy($SNIES);
        return response()->json(['message' => 'Carrera eliminada correctamente']);
    }
}
