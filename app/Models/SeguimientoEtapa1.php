<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeguimientoEtapa1 extends Model
{
    // Laravel pluralizaría el nombre como "seguimiento_etapa1s"
    protected $table = 'seguimiento_etapa1';

    protected $fillable = [
        'carrera_id', 'capturado_por', 'anio', 'plan', 'nivel',
        'sector_educativo', 'sector_primario', 'sector_secundario', 'sector_terciario',
        'institucion_publica', 'institucion_privada',
        'perfil_si', 'perfil_no', 'perfil_parcial',
        'estudiantes', 'sin_empleo', 'sin_ubicar',
    ];

    public function carrera(): BelongsTo
    {
        return $this->belongsTo(Carrera::class);
    }

    public function capturista(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'capturado_por');
    }

    public function getTotalUbicadosAttribute(): int
    {
        return $this->sector_educativo + $this->sector_primario
            + $this->sector_secundario + $this->sector_terciario;
    }

    public function getTotalesSinUbicarAttribute(): int
    {
        return $this->estudiantes + $this->sin_empleo + $this->sin_ubicar;
    }

    public function getTotalEgresadosAttribute(): int
    {
        return $this->total_ubicados + $this->totales_sin_ubicar;
    }
}