<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProspectoHistorial extends Model
{
    protected $table = 'prospecto_historial';

    protected $fillable = [
        'prospecto_id',
        'tipo',
        'descripcion',
        'user_id',
    ];

    public function prospecto()
    {
        return $this->belongsTo(Prospecto::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
