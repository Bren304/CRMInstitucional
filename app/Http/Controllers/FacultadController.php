<?php

namespace App\Http\Controllers;

use App\Models\Facultad;
use Illuminate\Http\Request;

class FacultadController extends Controller
{
    public function index()
    {
        $facultades = Facultad::all();
        return response()->json($facultades);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => 'boolean',
        ]);

        $facultad = Facultad::create($validated);
        return response()->json($facultad, 201);
    }

    public function show($id)
    {
        $facultad = Facultad::findOrFail($id);
        return response()->json($facultad);
    }

    public function update(Request $request, $id)
    {
        $facultad = Facultad::findOrFail($id);
        $facultad->update($request->all());
        return response()->json($facultad);
    }

    public function destroy($id)
    {
        Facultad::destroy($id);
        return response()->json(['message' => 'Facultad eliminada correctamente']);
    }
}
