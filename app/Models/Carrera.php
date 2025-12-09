<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    protected $table = 'carreras';

    protected $fillable = [
        'SNIES',
        'nombre',
        'descripcion',
        'programa_id',
        'nivel',
        'modalidad',
        'duracion',
        'creditos',
        'estado',
        'facultad_id',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'duracion' => 'integer',
        'creditos' => 'integer',
    ];

    // Relaciones
    public function facultad()
    {
        return $this->belongsTo(Facultad::class);
    }

    public function preregistros()
    {
        return $this->belongsToMany(Preregistro::class, 'carrera_preregistro')->withTimestamps();
    }

    public function programa()
    {
        return $this->belongsTo(Programa::class);
    }
}
