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


    /**
     * Confirmación desde el enlace del correo
     */
    public function confirmarCorreo($token)
    {
        $preregistro = Preregistro::where('token_confirmacion', $token)->firstOrFail();

        // Crear el prospecto copiando los datos del preregistro
        try{
            Prospecto::create([
                'nombre_completo' => $preregistro->nombre_completo,
                'email' => $preregistro->email,
                'telefono' => $preregistro->telefono,
                'facultad' => $preregistro->facultad_id,
                'programa_interes' => $preregistro->programa_interes,
                'fecha_preregistro' => $preregistro->fecha_preregistro,
                'campana_marketing' => $preregistro->campana_marketing,
                'estado' => 'Nuevo',
            ]);
        } catch (\Exception $e){
            \Log::error("Error creando prospecto para {$preregistro->email}: " . $e->getMessage());
        }

        // Marcamos el preregistro como confirmado
        $preregistro->update(['confirmado' => true]);

        return view('confirmacion-exitosa');
    }
}
