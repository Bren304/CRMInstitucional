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
        'nivel',
        'modalidad',
        'duracion',
        'creditos',
        'valor_semestre',
        'valor_matricula',
        'estado',
        'facultad_id',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'valor_semestre' => 'decimal:2',
        'valor_matricula' => 'decimal:2',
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
}
