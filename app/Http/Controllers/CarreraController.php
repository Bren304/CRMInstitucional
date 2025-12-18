<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Models\Facultad;
use App\Models\Programa;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    public function index()
    {
        $carreras = Carrera::with('facultad')->get();
        return view('carreras.index', compact('carreras'));
    }

    public function create()
    {
        $facultades = Facultad::all();
        $programas = Programa::all();
        return view('carreras.create', compact('facultades', 'programas'));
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
            'facultad_id' => 'required|exists:facultades,id',
            'programa_id' => 'required|exists:programas,id',
        ]);

        Carrera::create($validated);

        return redirect()->route('carreras.index')
            ->with('success', 'Carrera creada correctamente.');
    }

    public function show($id)
    {
        $carrera = Carrera::with('facultad')->findOrFail($id);
        return response()->json($carrera);
    }

    public function edit($id)
    {
        $carrera = Carrera::findOrFail($id);
        $facultades = Facultad::all();
        $programas = Programa::all();

        return view('carreras.edit', compact('carrera', 'facultades', 'programas'));
    }

    public function update(Request $request, $id)
    {
        $carrera = Carrera::findOrFail($id);

        $validated = $request->validate([
            'SNIES' => 'sometimes|required|string|unique:carreras,SNIES,' . $id,
            'nombre' => 'sometimes|required|string|max:255',
            'descripcion' => 'nullable|string',
            'nivel' => 'sometimes|required|in:Pregrado,Tecnológico',
            'modalidad' => 'sometimes|required|string',
            'duracion' => 'sometimes|required|integer|min:1',
            'creditos' => 'sometimes|required|integer|min:1',
            'valor_semestre' => 'sometimes|required|numeric|min:0',
            'valor_matricula' => 'sometimes|required|numeric|min:0',
            'facultad_id' => 'sometimes|required|exists:facultades,id',
            'programa_id' => 'sometimes|required|exists:programas,id',
            'estado' => 'sometimes|required|integer',
        ]);

        $carrera->update($validated);

        return redirect()
            ->route('carreras.index')
            ->with('success', 'Carrera actualizada correctamente');
    }

    public function destroy($id)
    {
        $carrera = Carrera::findOrFail($id);
        $carrera->delete();
        
        return redirect()->route('carreras.index')
            ->with('success', 'Carrera eliminada correctamente.');
    }
}
