<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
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

    // Suma de los cuatro sectores (G15 en las hojas por carrera)
    public function getTotalEnSectorAttribute(): int
    {
        return $this->sector_educativo + $this->sector_primario
            + $this->sector_secundario + $this->sector_terciario;
    }

    // "Total Ubicados" del Excel: en sector + estudiantes + sin empleo
    public function getTotalUbicadosAttribute(): int
    {
        return $this->total_en_sector + $this->estudiantes + $this->sin_empleo;
    }

    // "Totales Sin Ubicar" del Excel: solo los que no se localizaron
    public function getTotalesSinUbicarAttribute(): int
    {
        return $this->sin_ubicar;
    }

    public function getTotalEgresadosAttribute(): int
    {
        return $this->total_ubicados + $this->totales_sin_ubicar;
    }
    public static function ultimos(?int $carreraId = null, ?string $plan = null): Collection
    {
        return static::query()
            ->with('carrera:id,nombre,clave')
            ->when($carreraId, fn ($q) => $q->where('carrera_id', $carreraId))
            ->when($plan, fn ($q) => $q->where('plan', $plan))
            ->orderByDesc('anio')
            ->get()
            ->unique(fn ($r) => "{$r->carrera_id}|{$r->plan}|{$r->nivel}")
            ->sortBy(fn ($r) => $r->plan . '|' . $r->carrera->nombre)
            ->values();
    }

}