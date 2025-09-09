<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'estados';

    protected $primaryKey = 'idest';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function roles()
    {
        return $this->hasMany(Role::class, 'fkest', 'idest');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'fkest', 'idest');
    }

    public function carreras()
    {
        return $this->hasMany(Carrera::class, 'fkest', 'idest');
    }
}
