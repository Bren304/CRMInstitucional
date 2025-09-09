<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facultad extends Model
{
    protected $table = 'facultades';

    protected $primaryKey = 'idfacu';

    protected $fillable = [
        'nomfac',
        'fkest',
    ];

    public function carreras()
    {
        return $this->hasMany(Carrera::class, 'fkfac', 'idfacu');
    }
}
