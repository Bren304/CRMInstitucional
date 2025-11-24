<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prospecto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_completo',
        'email',
        'telefono',
        'facultad',
        'programa_interes',
        'fecha_preregistro',
        'campana_marketing',
        'estado_seguimiento',
        'preregistro_id',
    ];

    /**
     * Relación con Preregistro original
     */
    public function preregistro()
    {
        return $this->belongsTo(Preregistro::class);
    }

    /**
     * Relación: un prospecto pertenece a una facultad.
     */
    public function facultad()
    {
        return $this->belongsTo(Facultad::class, 'facultad_id', 'id');
    }

    /**
     * Relación: un prospecto pertenece a una carrera.
     */
    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'programa_interes', 'SNIES');
    }
}
