<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Prospecto;
use App\Models\Facultad;
use App\Models\Carrera;
use App\Models\MassEmail;
use App\Mail\MassEmailNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class MassEmailController extends Controller
{
    public function index()
    {
        $emails = MassEmail::latest()->get();

        // Filtro por facultades y programas
        $facultades = Facultad::select('id', 'nombre')->orderBy('nombre')->get();
        $programas = Carrera::select('SNIES', 'nombre', 'facultad_id')->orderBy('nombre')->get();

        return view('mass_email.index', compact('emails', 'facultades', 'programas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asunto' => 'required|string|max:255',
            'cuerpo' => 'required|string',
            'archivo' => 'nullable|file|max:10240', // 10 MB
            'destinatario_tipo' => 'required|string|in:usuarios,prospectos', // NUEVO
        ]);

        // Guardar archivo si existe
        $archivoPath = null;
        if ($request->hasFile('archivo')) {
            $nombreArchivo = $request->file('archivo')->getClientOriginalName();
            $archivoPath = $request->file('archivo')->storeAs('attachments', $nombreArchivo);
        }

        // NUEVO: Obtener lista de destinatarios
        if ($request->destinatario_tipo === 'usuarios') {
            $correos = User::whereNotNull('email')->pluck('email')->toArray();
        } else {
            $query = Prospecto::query()->whereNotNull('email');

            if ($request->filled('facultad')) {
                $query->where('facultad', $request->facultad);
            }
            if ($request->filled('programa_interes')) {
                $query->where('programa_interes', $request->programa_interes);
            }

            $correos = $query->pluck('email')->toArray();
        }

        // Registrar envío
        $registro = MassEmail::create([
            'asunto' => $request->asunto,
            'cuerpo' => $request->cuerpo,
            'archivo' => $archivoPath,
            'destinatarios' => count($correos),
            'estado' => 'pendiente',
        ]);

        try {
            Mail::to('no-reply@crm.com')
                ->bcc($correos)
                ->send(new MassEmailNotification([
                    'asunto' => $request->asunto,
                    'cuerpo' => $request->cuerpo,
                ], $archivoPath));

            $registro->update(['estado' => 'enviado']);

            return back()->with('success', 'Correo enviado correctamente a ' . count($correos) . ' destinatarios.');
        } catch (\Exception $e) {
            $registro->update(['estado' => 'fallido']);
            return back()->with('error', 'Error al enviar: ' . $e->getMessage());
        }
    }
}
