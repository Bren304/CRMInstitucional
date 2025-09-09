<?php

namespace App\Http\Controllers;

use App\Models\Estado;
use Illuminate\Http\Request;

class EstadoController extends Controller
{
    public function index()
    {
        return response()->json(Estado::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $estado = Estado::create($validated);

        return response()->json($estado, 201);
    }

    public function show(Estado $estado)
    {
        return response()->json($estado);
    }

    public function update(Request $request, Estado $estado)
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $estado->update($validated);

        return response()->json($estado);
    }

    public function destroy(Estado $estado)
    {
        $estado->delete();
        return response()->json(null, 204);
    }
}
