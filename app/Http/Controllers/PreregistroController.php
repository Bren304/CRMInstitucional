<?php

namespace App\Http\Controllers;

use App\Models\Preregistro;
use Illuminate\Http\Request;
use App\Models\Facultad;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ConfirmarCorreoMail;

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

        // Generar token de confirmación único
        $validated['token_confirmacion'] = Str::random(60);
        $validated['confirmado'] = false;

        // Crear el prerregistro
        $preregistro = Preregistro::create($validated);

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
