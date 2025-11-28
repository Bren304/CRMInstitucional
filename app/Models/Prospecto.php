<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prospecto extends Model
{
    use HasFactory;

    protected $fillable = [
        'dni',
        'nombre_completo',
        'email',
        'telefono',
        'facultad_id',
        'campana_marketing',
        'estado_seguimiento',
        'activo',
    ];

    public function facultad()
    {
        return $this->belongsTo(Facultad::class, 'facultad_id', 'id');
    }

    public function carreras()
    {
        return $this->belongsToMany(Carrera::class, 'carrera_prospecto');
    }

    // Función reutilizable del sistema
    public function registrarHistorial($descripcion, $tipo)
    {
        $this->historial()->create([
            'descripcion' => $descripcion,
            'tipo' => $tipo,
            'user_id' => auth()->id(),
        ]);
    }

    public function historial()
    {
        return $this->hasMany(ProspectoHistorial::class);
    }

    public function estudiante()
    {
        return $this->hasOne(Estudiante::class);
    }
}
