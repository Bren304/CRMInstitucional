<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MassEmail extends Model
{
    protected $fillable = [
        'asunto', 'cuerpo', 'archivo', 'destinatarios', 'estado'
    ];
}
