<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Preregistro extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla.
     */
    protected $table = 'preregistros';

    /**
     * Campos que pueden asignarse masivamente.
     */
    protected $fillable = [
        'nombre_completo',
        'email',
        'telefono',
        'programa_interes',
        'fecha_preregistro',
        'campana_marketing',
        'token_confirmacion',
        'confirmado',
    ];

    /**
     * Conversiones de tipo.
     */
    protected $casts = [
        'fecha_preregistro' => 'date',
    ];

    /**
     * Relación: un preregistro pertenece a una carrera (por SNIES).
     */
    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'programa_interes', 'SNIES');
    }
}
