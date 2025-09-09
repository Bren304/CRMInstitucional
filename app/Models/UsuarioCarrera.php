<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class UsuarioCarrera extends Pivot
{
    protected $table = 'usuario_carrera';

    protected $fillable = [
        'fkusu',
        'fkcar',
        'matdate',
        'egrdate',
    ];
}
