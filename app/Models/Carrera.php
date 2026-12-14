<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrera extends Model
{
    protected $table = 'carreras';

    public $timestamps = false;

    protected $fillable = ['clave', 'nombre', 'plan_estudios', 'nivel'];

    public function egresados(): HasMany
    {
        return $this->hasMany(Egresado::class);
    }
}