<?php

namespace App\Http\Controllers;

use App\Models\Preregistro;
use Illuminate\Http\Request;
use App\Models\Facultad;
use App\Models\Carrera;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ConfirmarCorreoMail;

class PreregistroController extends Controller
{
    public function index()
    {
        $preregistros = Preregistro::with('carreras')->get();
        return response()->json($preregistros);
    }

    public function create()
    {
        $facultades = Facultad::all();
        $carreras = Carrera::all();

        return view('preregistros.create', compact('facultades', 'carreras'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dni' => 'required|string|unique:preregistros,dni',
            'nombre_completo' => 'required|string|max:255',
            'email' => 'required|email|unique:preregistros,email',
            'telefono' => 'nullable|string|max:20',
            'facultad_id' => 'required|exists:facultades,id',

            // carreras seleccionadas
            'carreras' => 'required|array',
            'carreras.*' => 'exists:carreras,id',

            'campana_marketing' => 'nullable|string|max:50',
        ]);

        // Extraer carreras y removerlas del array
        $carreras = $validated['carreras'];
        unset($validated['carreras']);

        // Token y campos automáticos
        $validated['token_confirmacion'] = Str::random(60);
        $validated['confirmado'] = false;

        // Crear el preregistro
        $preregistro = Preregistro::create($validated);

        // Guardar relación muchos-a-muchos
        $preregistro->carreras()->sync($carreras);

        // Enviar correo de confirmación
        try {
            Mail::to($preregistro->email)->send(new ConfirmarCorreoMail($preregistro));
        } catch (\Exception $e) {
            \Log::error("Error enviando correo a {$preregistro->email}: " . $e->getMessage());
            return redirect()->back()->with('error', 'No se pudo enviar el correo de confirmación.');
        }

        return redirect()->back()->with('success', '¡Prerregistro enviado! Revisa tu correo para confirmar tu registro.');
    }

    public function show($id)
    {
        $preregistro = Preregistro::with('carreras')->findOrFail($id);
        return response()->json($preregistro);
    }

    public function update(Request $request, $id)
    {
        $preregistro = Preregistro::findOrFail($id);

        $validated = $request->validate([
            'dni' => 'sometimes|required|string|unique:preregistros,dni,' . $id,
            'nombre_completo' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:preregistros,email,' . $id,
            'telefono' => 'nullable|string|max:20',
            'facultad_id' => 'sometimes|required|exists:facultades,id',

            'carreras' => 'sometimes|array',
            'carreras.*' => 'exists:carreras,id',

            'campana_marketing' => 'nullable|string|max:50',
        ]);

        // Extraer carreras si vienen
        if ($request->has('carreras')) {
            $carreras = $validated['carreras'];
            unset($validated['carreras']);
        }

        // Actualizar datos base
        $preregistro->update($validated);

        // Actualizar tabla pivote
        if (isset($carreras)) {
            $preregistro->carreras()->sync($carreras);
        }

        return response()->json($preregistro->load('carreras'));
    }

    public function destroy($id)
    {
        $preregistro = Preregistro::findOrFail($id);

        // Limpiar tabla pivote antes de borrar
        $preregistro->carreras()->detach();

        $preregistro->delete();

        return response()->json(['message' => 'Preregistro eliminado correctamente']);
    }
}
