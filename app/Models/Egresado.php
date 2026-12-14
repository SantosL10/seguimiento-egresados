<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Egresado extends Model
{

    public const SEXOS = ['Femenino', 'Masculino', 'Otro'];

    public const ESTADOS_CIVILES = ['Soltero(a)', 'Casado(a)', 'Unión libre', 'Divorciado(a)', 'Viudo(a)'];
    protected $table = 'egresados';

    protected $fillable = [
        'carrera_id', 'registrado_por', 'no_control', 'nombre',
        'fecha_nacimiento', 'curp', 'sexo', 'estado_civil',
        'domicilio', 'ciudad', 'municipio', 'estado', 'telefono',
        'especialidad', 'fecha_egreso', 'titulado',
        'dominio_ingles', 'dominio_otro_idioma', 'manejo_paqueteria',
        'verificado',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'fecha_egreso' => 'date',
        'titulado' => 'boolean',
        'verificado' => 'boolean',
    ];

    public function carrera(): BelongsTo
    {
        return $this->belongsTo(Carrera::class);
    }

    public function ubicaciones(): HasMany
    {
        return $this->hasMany(Ubicacion::class);
    }

    // La ubicación más reciente (la de mayor id)
    public function ubicacionActual(): HasOne
    {
        return $this->hasOne(Ubicacion::class)->latestOfMany();
    }

    public function scopeBuscar(Builder $consulta, ?string $texto): Builder
    {
        $texto = trim((string) $texto);

        if ($texto === '') {
            return $consulta;
        }

        return $consulta->where(function (Builder $q) use ($texto) {
            $q->where('nombre', 'like', "%{$texto}%")
              ->orWhere('no_control', 'like', "%{$texto}%");
        });
    }
}