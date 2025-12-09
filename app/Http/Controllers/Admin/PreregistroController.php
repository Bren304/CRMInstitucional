<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Preregistro;
use App\Models\Prospecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ConfirmarCorreoMail;
use Illuminate\Support\Str;

class PreregistroController extends Controller
{
    public function index()
    {
        $preregistros = Preregistro::latest()->paginate(10);
        return view('admin.preregistros.index', compact('preregistros'));
    }

    public function enviarCorreos(Request $request)
    {
        // Solo obtener los preregistros que NO han confirmado su correo
        $preregistros = Preregistro::whereNull('confirmado')
            ->orWhere('confirmado', false)
            ->get();

        if ($preregistros->isEmpty()) {
            return redirect()->back()->with('success', 'Todos los preregistros ya están confirmados.');
        }

        $enviados = 0;

        foreach ($preregistros as $preregistro) {
            try {
                // Aseguramos que tenga un token antes de enviar
                if (empty($preregistro->token_confirmacion)) {
                    $preregistro->token_confirmacion = \Str::uuid();
                    $preregistro->save();
                }

                \Mail::to($preregistro->email)->send(new \App\Mail\ConfirmarCorreoMail($preregistro));
                $enviados++;
            } catch (\Exception $e) {
                \Log::error("Error enviando correo a {$preregistro->email}: " . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', "Se enviaron {$enviados} correos de confirmación a usuarios pendientes.");
    }

    // Confirmar con enlace en correo
    public function confirmarCorreo($token)
    {
        $preregistro = Preregistro::where('token_confirmacion', $token)->firstOrFail();

        if (!$preregistro) {
            return view('guest.confirmacion-error', [
                'mensaje' => 'El enlace de confirmación no es válido o ya ha sido usado.'
            ]);
        }

        // Evitar duplicados
        if (Prospecto::where('email', $preregistro->email)->exists()) {
            return view('guest.confirmacion-error', [
                'mensaje' => 'Este correo ya fue confirmado anteriormente.'
            ]);
        }

        try {
            // Crear prospecto y GUARDARLO EN VARIABLE
            $prospecto = Prospecto::create([
                'dni' => $preregistro->dni,
                'nombre_completo' => $preregistro->nombre_completo,
                'email' => $preregistro->email,
                'telefono' => $preregistro->telefono,
                'facultad_id' => $preregistro->facultad_id,
                'campana_marketing' => $preregistro->campana_marketing,
                'estado_seguimiento' => 'Nuevo',
                'estado' => true,
            ]);

            // Copiar carreras many-to-many
            if ($preregistro->carreras()->count()) {
                $prospecto->carreras()->sync(
                    $preregistro->carreras->pluck('id')->toArray()
                );
            }

            // Marcar como confirmado
            $preregistro->update([
                'confirmado' => true,
                'token_confirmacion' => null
            ]);

            return view('guest.confirmacion-exitosa', [
                'nombre' => $preregistro->nombre_completo
            ]);

        } catch (\Exception $e) {

            \Log::error("Error en confirmación: ".$e->getMessage());

            return view('guest.confirmacion-error', [
                'mensaje' => 'Ocurrió un problema al confirmar tu correo. Inténtalo más tarde.'
            ]);
        }
    }
}
