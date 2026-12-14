<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ubicacion extends Model
{
    // Laravel pluralizaría "Ubicacion" como "ubicacions", por eso se declara
    protected $table = 'ubicaciones';

    protected $fillable = [
        'egresado_id', 'area_id', 'situacion', 'sector',
        'tipo_institucion', 'relacion_perfil', 'empresa_cargo',
    ];

    public const SITUACIONES = [
        'ubicado' => 'Ubicado',
        'estudiante' => 'Estudia',
        'sin_empleo' => 'Sin empleo',
        'no_ubicado' => 'Sin ubicar',
    ];

    public const SECTORES = [
        'educativo' => 'Educativo',
        'primario' => 'Primario',
        'secundario' => 'Secundario',
        'terciario' => 'Terciario',
    ];

    public const INSTITUCIONES = ['publica' => 'Pública', 'privada' => 'Privada'];

    public const PERFILES = ['si' => 'Sí', 'no' => 'No', 'parcial' => 'Parcial'];

    public function egresado(): BelongsTo
    {
        return $this->belongsTo(Egresado::class);
    }

    public function getSituacionEtiquetaAttribute(): string
    {
        return self::SITUACIONES[$this->situacion] ?? $this->situacion;
    }
}