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
    public const CURP_REGEX = '/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HMX](AS|BC|BS|CC|CL|CM|CS|CH|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/';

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