<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';

    protected $primaryKey = 'idrol';

    protected $fillable = [
        'nomrol',
        'descripcionrol',
        'fkest',
    ];

    public function estado()
    {
        return $this->belongsTo(Estado::class, 'fkest', 'idest');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'fkrol', 'idrol');
    }
}
