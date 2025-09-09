<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    protected $table = 'carreras';

    protected $primaryKey = 'idcar';

    protected $fillable = [
        'namecar',
        'desccar',
        'snies',
        'start',
        'end',
        'fkfac',
        'fkest',
    ];

    public function facultad()
    {
        return $this->belongsTo(Facultad::class, 'fkfac', 'idfacu');
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class, 'fkest', 'idest');
    }

    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'usuario_carrera', 'fkcar', 'fkuser')
                    ->withPivot('matdate', 'egrdate')
                    ->withTimestamps();
    }
}
