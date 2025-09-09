<?php

namespace App\Http\Controllers;

use App\Models\Facultad;
use Illuminate\Http\Request;

class FacultadController extends Controller
{
    public function index()
    {
        return response()->json(Facultad::with('carreras')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomfac' => 'required|string|max:255',
            'fkest' => 'required|exists:estados,idest',
        ]);

        $facultad = Facultad::create($validated);

        return response()->json($facultad, 201);
    }

    public function show(Facultad $facultad)
    {
        return response()->json($facultad->load('carreras'));
    }

    public function update(Request $request, Facultad $facultad)
    {
        $validated = $request->validate([
            'nomfac' => 'sometimes|string|max:255',
            'fkest' => 'sometimes|exists:estados,idest',
        ]);

        $facultad->update($validated);

        return response()->json($facultad);
    }

    public function destroy(Facultad $facultad)
    {
        $facultad->delete();
        return response()->json(null, 204);
    }
}
