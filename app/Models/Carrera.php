<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla.
     */
    protected $table = 'carreras';

    /**
     * Clave primaria personalizada.
     */
    protected $primaryKey = 'SNIES';
    public $incrementing = false; // No es autoincremental
    protected $keyType = 'string'; // Es de tipo string

    /**
     * Campos asignables en masa.
     */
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

    /**
     * Conversiones de tipo.
     */
    protected $casts = [
        'estado' => 'boolean',
        'valor_semestre' => 'decimal:2',
        'valor_matricula' => 'decimal:2',
    ];

    /**
     * Relación: una carrera pertenece a una facultad.
     */
    public function facultad()
    {
        return $this->belongsTo(Facultad::class);
    }

    public function preregistro(){
        return $this->hasMany(Preregistro::class, 'carrera_snies', 'SNIES');
    }
}
