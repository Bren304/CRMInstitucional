<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MassEmail;
use App\Mail\MassEmailNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class MassEmailController extends Controller
{
    public function index()
    {
        $emails = MassEmail::latest()->get(); // historial
        return view('mass_email.index', compact('emails'));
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
            $nombreArchivo = $request->file('archivo')->getClientOriginalName();
            $archivoPath = $request->file('archivo')->storeAs('attachments', $nombreArchivo);
        }

        // Obtener usuarios
        $usuarios = User::whereNotNull('email')->pluck('email')->toArray();

        // Registrar en la BD
        $registro = MassEmail::create([
            'asunto' => $request->asunto,
            'cuerpo' => $request->cuerpo,
            'archivo' => $archivoPath,
            'destinatarios' => count($usuarios),
            'estado' => 'pendiente',
        ]);

        try {
            // Envío en BCC (más rápido, un solo correo)
            Mail::to('no-reply@crm.com')
                ->bcc($usuarios)
                ->send(new MassEmailNotification([
                    'asunto' => $request->asunto,
                    'cuerpo' => $request->cuerpo,
                ], $archivoPath));

            $registro->update(['estado' => 'enviado']);

            return back()->with('success', 'Correo masivo enviado correctamente a ' . count($usuarios) . ' usuarios.');
        } catch (\Exception $e) {
            $registro->update(['estado' => 'fallido']);
            return back()->with('error', 'Error al enviar: ' . $e->getMessage());
        }
    }
}
