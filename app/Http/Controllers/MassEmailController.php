<?php

namespace App\Http\Controllers;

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

        // Filtros
        $facultades = Facultad::select('id', 'nombre')->orderBy('nombre')->get();
        $carreras   = Carrera::select('id', 'nombre', 'facultad_id')->orderBy('nombre')->get();

        return view('mass_email.index', compact('emails', 'facultades', 'carreras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asunto' => 'required|string|max:255',
            'cuerpo' => 'required|string',
            'archivo' => 'nullable|file|max:10240', // 10 MB
        ]);

        // Guardar archivo si existe
        $archivoPath = null;
        if ($request->hasFile('archivo')) {
            $nombreArchivo = time() . '_' . $request->file('archivo')->getClientOriginalName();
            $archivoPath = $request->file('archivo')->storeAs('attachments', $nombreArchivo);
        }

        // Filtro de correos
        $query = Prospecto::query()->whereNotNull('email');

        // Filtrar por facultad
        if ($request->filled('facultad')) {
            $query->whereHas('carreras', function ($q) use ($request) {
                $q->where('facultad_id', $request->facultad);
            });
        }

        // Filtrar por carrera
        if ($request->filled('programa_interes')) {
            $query->whereHas('carreras', function ($q) use ($request) {
                $q->where('carreras.id', $request->programa_interes);
            });
        }

        // Obtener los correos finales
        $correos = $query->pluck('email')->unique()->toArray();

        // Registrar envío
        $registro = MassEmail::create([
            'asunto' => $request->asunto,
            'cuerpo' => $request->cuerpo,
            'archivo' => $archivoPath,
            'destinatarios' => count($correos),
            'estado' => 'pendiente',
        ]);

        try {
            // Enviar como BCC
            Mail::to('no-reply@crm.com')
                ->bcc($correos)
                ->send(new MassEmailNotification([
                    'asunto' => $request->asunto,
                    'cuerpo' => $request->cuerpo,
                ], $archivoPath));

            $registro->update(['estado' => 'enviado']);

            // Registrar en el historial de prospectos
            $prospectosFiltrados = $query->get();  

            foreach ($prospectosFiltrados as $prospecto) {
                \App\Models\ProspectoHistorial::create([
                    'prospecto_id' => $prospecto->id,
                    'tipo' => 'correo',
                    'descripcion' => 'Se envió el correo masivo con el asunto: "' . $request->asunto . '"',
                    'user_id' => auth()->id(),
                    'created_at' => now(),
                ]);
            }

            return back()->with('success', 'Correo enviado a ' . count($correos) . ' prospectos.');
        } catch (\Exception $e) {
            $registro->update(['estado' => 'fallido']);
            return back()->with('error', 'Error al enviar: ' . $e->getMessage());
        }
    }
}
