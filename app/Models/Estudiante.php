<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Estudiante extends Model
{
    use HasFactory;

    protected $fillable = [
        'prospecto_id',
        'matricula',
        'dni',
        'nombre_completo',
        'email',
        'telefono',
        'facultad_id',
        'carrera_id',
        'semestre_actual',
        'promedio_semestre',
        'promedio_general',
        'graduado',
        'estado',
    ];

    protected $casts = [
        'graduado' => 'boolean',
    ];

    // ----------------------------------
    // Relaciones
    // ----------------------------------

    public function prospecto()
    {
        return $this->belongsTo(Prospecto::class);
    }

    public function facultad()
    {
        return $this->belongsTo(Facultad::class);
    }

    public function carrera()
    {
        return $this->belongsTo(Carrera::class);
    }
}
