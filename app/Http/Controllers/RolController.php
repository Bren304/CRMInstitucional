<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    public function index()
    {
        return response()->json(Rol::with('estado')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomrol' => 'required|string|max:255',
            'descripcionrol' => 'nullable|string',
            'fkest' => 'required|exists:estados,idest',
        ]);

        $rol = Rol::create($validated);

        return response()->json($rol, 201);
    }

    public function show(Rol $rol)
    {
        return response()->json($rol->load('estado'));
    }

    public function update(Request $request, Rol $rol)
    {
        $validated = $request->validate([
            'nomrol' => 'sometimes|string|max:255',
            'descripcionrol' => 'nullable|string',
            'fkest' => 'sometimes|exists:estados,idest',
        ]);

        $rol->update($validated);

        return response()->json($rol);
    }

    public function destroy(Rol $rol)
    {
        $rol->delete();
        return response()->json(null, 204);
    }
}
