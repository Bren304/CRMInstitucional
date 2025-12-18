<?php

namespace App\Http\Controllers;

use App\Models\Prospecto;
use App\Models\Estudiante;
use App\Models\Facultad;
use App\Models\Carrera;
use App\Models\MassEmail;
use App\Models\ProspectoHistorial;
use App\Mail\MassEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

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
            'tipo_destinatario' => 'required|in:prospectos,estudiantes,egresados',
            'asunto'            => 'required|string|max:255',
            'cuerpo'            => 'required|string',
            'archivo'           => 'nullable|file|max:10240', // 10 MB
            'facultad'          => 'nullable|integer|exists:facultades,id',
            'programa_interes'  => 'nullable|integer|exists:carreras,id',
        ]);

        $user = auth()->user();

        // Guardar archivo si existe
        $archivoPath = null;
        if ($request->hasFile('archivo')) {
            $nombreArchivo = time() . '_' . Str::slug(pathinfo($request->file('archivo')->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $request->file('archivo')->getClientOriginalExtension();
            $archivoPath = $request->file('archivo')->storeAs('attachments', $nombreArchivo);
        }

        // Determinar facultad del usuario (si aplica) de forma segura:
        $userFacultadId = null;
        if (!empty($user->facultad_id)) {
            $userFacultadId = $user->facultad_id;
        } elseif (!empty($user->programa)) {
            // si el usuario solo tiene programa (id de carrera), obtener facultad desde la carrera
            $c = Carrera::find($user->programa_id);
            $userFacultadId = $c ? $c->facultad_id : null;
        }

        // Determinar programa (carrera) del usuario (si aplica) de forma segura:
        $userProgramaId = $user->programa_id ?? null;

        // Construir consulta según tipo de destinatario
        $tipo = $request->tipo_destinatario;
        $query = null;

        if ($tipo === 'prospectos') {
            $query = Prospecto::query()->whereNotNull('email');

            // Filtros por selección en formulario
            if ($request->filled('facultad')) {
                $query->whereHas('carreras', function ($q) use ($request) {
                    $q->where('facultad_id', $request->facultad);
                });
            }

            if ($request->filled('programa_interes')) {
                $query->whereHas('carreras', function ($q) use ($request) {
                    $q->where('carreras.id', $request->programa_interes);
                });
            }

            // Restringir por rol
            if ($user->rol === 'decanatura' && $userFacultadId) {
                $query->whereHas('carreras', function ($q) use ($userFacultadId) {
                    $q->where('facultad_id', $userFacultadId);
                });
            }

            if ($user->rol === 'coordinacion' && $userProgramaId) {
                $query->whereHas('carreras', function ($q) use ($userProgramaId) {
                    $q->where('id', $userProgramaId);
                });
            }
        }

        if ($tipo === 'estudiantes') {
            // Los estudiantes usan campo 'email' en tu modelo Estudiante
            $query = Estudiante::query()->whereNotNull('email');

            // CAE: estudiantes en alerta/peligro -> promedio_semestre <= 3.5
            if ($user->role->value === 'cae') {
                $query->where('promedio_semestre', '<=', 3.5);
            }

            // Decanatura: limitar a su facultad (si aplica)
            if ($user->role->value === 'decanatura' && $userFacultadId) {
                $query->where('facultad_id', $userFacultadId);
            }

            // Coordinación: limitar a su carrera/programa (si aplica)
            if ($user->role->value === 'coordinacion' && $userProgramaId) {
                $query->where('carrera_id', $userProgramaId);
            }

            // Filtros opcionales desde formulario (admin y otros roles podrán usar)
            if ($request->filled('facultad')) {
                $query->where('facultad_id', $request->facultad);
            }

            if ($request->filled('programa_interes')) {
                $query->where('carrera_id', $request->programa_interes);
            }
        }

        if ($tipo === 'egresados') {
            // Egresados son estudiantes con 'graduado' = true
            $query = Estudiante::query()->whereNotNull('email')->where('graduado', true);

            // Decanatura: limitar a su facultad (si aplica)
            if ($user->role->value === 'decanatura' && $userFacultadId) {
                $query->where('facultad_id', $userFacultadId);
            }

            // Coordinación: limitar a su carrera/programa (si aplica)
            if ($user->role->value === 'coordinacion' && $userProgramaId) {
                $query->where('carrera_id', $userProgramaId);
            }

            // Filtros opcionales desde formulario
            if ($request->filled('facultad')) {
                $query->where('facultad_id', $request->facultad);
            }

            if ($request->filled('programa_interes')) {
                $query->where('carrera_id', $request->programa_interes);
            }
        }

        // Si por alguna razón no se armó la query
        if (! $query) {
            return back()->with('error', 'Tipo de destinatario inválido o configuración incompleta.');
        }

        // Obtener correos (recolectar el campo 'email' que usan prospectos y estudiantes)
        // Para prospectos y egresados/estudiantes el campo es 'email'.
        // Usamos chunking/collect por si son muchos registros (pero aquí simple get() está bien).
        $lista = $query->get();

        $correos = $lista->pluck('email')->filter()->unique()->values()->all();

        if (empty($correos)) {
            return back()->with('error', 'No se encontraron destinatarios con correo válido para los filtros seleccionados.');
        }

        // Registrar envío
        $registro = MassEmail::create([
            'tipo_destinatario' => $tipo,
            'asunto'            => $request->asunto,
            'cuerpo'            => $request->cuerpo,
            'archivo'           => $archivoPath,
            'destinatarios'     => count($correos),
            'estado'            => 'pendiente',
        ]);

        try {
            // Envío vía BCC a una casilla 'no-reply' con los correos en bcc
            Mail::to('no-reply@crm.com')
                ->bcc($correos)
                ->send(new MassEmailNotification([
                    'asunto' => $request->asunto,
                    'cuerpo' => $request->cuerpo,
                ], $archivoPath));

            $registro->update(['estado' => 'enviado']);

            // Registrar en historial: Solo para prospectos (según tu estructura)
            if ($tipo === 'prospectos') {
                foreach ($lista as $prospecto) {
                    ProspectoHistorial::create([
                        'prospecto_id' => $prospecto->id,
                        'tipo'         => 'correo',
                        'descripcion'  => 'Correo masivo enviado: "' . $request->asunto . '"',
                        'user_id'      => auth()->id(),
                    ]);
                }
            }

            return back()->with('success', "Correo enviado a " . count($correos) . " destinatarios.");

        } catch (\Exception $e) {
            // Marcar como fallido y devolver mensaje (puedes loguear $e->getMessage() si quieres)
            $registro->update(['estado' => 'fallido']);
            return back()->with('error', 'Error al enviar: ' . $e->getMessage());
        }
    }
}
