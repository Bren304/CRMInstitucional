<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programa extends Model
{
    protected $table = 'programas';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Relaciones
    public function carreras()
    {
        return $this->hasMany(Carrera::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
