<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Egresado;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function mostrar(): View
    {
        $totalEgresados = Egresado::count();
        $sinVerificar = Egresado::where('verificado', false)->count();
        $verificados = $totalEgresados - $sinVerificar;

        $resumen = [
            ['titulo' => 'Egresados registrados', 'valor' => $totalEgresados],
            ['titulo' => 'Sin verificar', 'valor' => $sinVerificar],
            ['titulo' => 'Verificados', 'valor' => $verificados],
        ];

        $pendientes = Egresado::with('carrera')
            ->where('verificado', false)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('resumen', 'pendientes'));
    }
}