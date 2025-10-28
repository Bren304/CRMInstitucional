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
}
