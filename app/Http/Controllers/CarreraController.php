<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    public function index()
    {
        return response()->json(Carrera::with(['facultad', 'estado', 'usuarios'])->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'namecar' => 'required|string|max:255',
            'desccar' => 'nullable|string',
            'snies' => 'required|string|max:50',
            'start' => 'required|date',
            'end' => 'nullable|date',
            'fkfac' => 'required|exists:facultades,idfacu',
            'fkest' => 'required|exists:estados,idest',
        ]);

        $carrera = Carrera::create($validated);

        return response()->json($carrera, 201);
    }

    public function show(Carrera $carrera)
    {
        return response()->json($carrera->load(['facultad', 'estado', 'usuarios']));
    }

    public function update(Request $request, Carrera $carrera)
    {
        $validated = $request->validate([
            'namecar' => 'sometimes|string|max:255',
            'desccar' => 'nullable|string',
            'snies' => 'sometimes|string|max:50',
            'start' => 'sometimes|date',
            'end' => 'nullable|date',
            'fkfac' => 'sometimes|exists:facultades,idfacu',
            'fkest' => 'sometimes|exists:estados,idest',
        ]);

        $carrera->update($validated);

        return response()->json($carrera);
    }

    public function destroy(Carrera $carrera)
    {
        $carrera->delete();
        return response()->json(null, 204);
    }
}
