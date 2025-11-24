<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Preregistro extends Model
{
    use HasFactory;

    protected $table = 'preregistros';

    protected $fillable = [
        'dni',
        'nombre_completo',
        'email',
        'telefono',
        'facultad_id',
        'carrera_id',
        'fecha_preregistro',
        'campana_marketing',
        'token_confirmacion',
        'confirmado',
    ];

    protected $casts = [
        'fecha_preregistro' => 'date',
        'confirmado' => 'boolean',
    ];

    public function carrera()
    {
        return $this->belongsToMany(Carrera::class, 'carrera_preregistro');
    }

    public function facultad()
    {
        return $this->belongsTo(Facultad::class, 'facultad_id', 'id');
    }

    public function scopeConfirmados($query)
    {
        return $query->where('confirmado', true);
    }
}
