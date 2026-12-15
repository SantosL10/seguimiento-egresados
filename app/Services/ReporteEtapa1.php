<?php

namespace App\Services;

use App\Models\Carrera;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteEtapa1
{
    private const AZUL = 'FF1B396A';
    private const DORADO = 'FFFFC000';
    private const GRIS_CLARO = 'FFEFEFEF';
    private const GRIS = 'FFDDDDDD';
    private const BLANCO = 'FFFFFFFF';

    // Columnas D a L, en el orden del encabezado
    private const CAMPOS = [
        'sector_educativo', 'sector_primario', 'sector_secundario', 'sector_terciario',
        'institucion_publica', 'institucion_privada',
        'perfil_si', 'perfil_no', 'perfil_parcial',
    ];

    // Nombre de pestaña según el prefijo de la clave de la carrera
    private const NOMBRES_HOJA = [
        'ARQU' => 'ARQUITECTURA',
        'GAST' => 'GASTRONOMIA',
        'IEME' => 'ELECTROMECANICA',
        'IGEM' => 'GESTION',
        'IIAL' => 'ALIMENTARIAS',
        'ISIC' => 'SISTEMAS',
        'IIND' => 'INDUSTRIAL',
        'LADM' => 'ADMINISTRACION',
    ];

    public function descargar(Collection $registros): StreamedResponse
    {
        $libro = $this->construir($registros);
        $archivo = 'Seguimiento_egresados_Etapa1_' . now()->format('Y-m-d') . '.xlsx';

        return response()->streamDownload(function () use ($libro) {
            (new Xlsx($libro))->save('php://output');
        }, $archivo, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function construir(Collection $registros): Spreadsheet
    {
        $libro = new Spreadsheet();

        $general = $libro->getActiveSheet();
        $general->setTitle('Etapa 1');
        $this->escribirResumen($general, 'Seguimiento de egresados — Etapa 1', $registros);

        $usados = ['Etapa 1'];

        $porCarrera = $registros
            ->sortBy(fn ($r) => $r->carrera->nombre)
            ->groupBy('carrera_id');

        foreach ($porCarrera as $filas) {
            $carrera = $filas->first()->carrera;

            $hoja = $libro->createSheet();
            $titulo = $this->nombreHoja($carrera, $usados);
            $hoja->setTitle($titulo);
            $usados[] = $titulo;

            $this->escribirResumen(
                $hoja,
                mb_strtoupper($carrera->nombre),
                $filas->sortBy('plan')->values()
            );
        }

        $libro->setActiveSheetIndex(0);

        return $libro;
    }

    private function escribirResumen(Worksheet $hoja, string $titulo, Collection $registros): void
    {
        $primera = 4;
        $ultima = $primera + $registros->count() - 1;
        $totales = $ultima + 1;
        $seguimiento = $totales + 1;
        $estudiantes = $seguimiento + 2;
        $sinEmpleo = $estudiantes + 1;
        $sinUbicar = $estudiantes + 2;
        $totalUbicados = $sinUbicar + 2;
        $totalSinUbicar = $totalUbicados + 1;
        $totalEgresados = $totalUbicados + 2;

        $hoja->setCellValue('A1', $titulo);
        $hoja->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => self::AZUL]],
        ]);

        // Encabezados
        foreach (['A' => 'PLAN', 'B' => 'PROGRAMA', 'C' => 'NIVEL', 'M' => 'AÑO'] as $col => $texto) {
            $hoja->setCellValue("{$col}2", $texto);
            $hoja->mergeCells("{$col}2:{$col}3");
        }

        foreach (['D2:G2' => 'SECTOR', 'H2:I2' => 'INSTITUCIÓN', 'J2:L2' => 'A SU PERFIL'] as $rango => $texto) {
            $hoja->setCellValue(explode(':', $rango)[0], $texto);
            $hoja->mergeCells($rango);
        }

        $subtitulos = ['EDUCATIVO', 'PRIMARIO', 'SECUNDARIO', 'TERCIARIO', 'PÚBLICA', 'PRIVADA', 'SÍ', 'NO', 'PARCIAL'];
        foreach ($subtitulos as $i => $texto) {
            $hoja->setCellValue(Coordinate::stringFromColumnIndex(4 + $i) . '3', $texto);
        }

        $hoja->getStyle('A2:M3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12, 'color' => ['argb' => self::BLANCO]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::AZUL]],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => $this->bordes(),
        ]);

        $hoja->getStyle('D3:L3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['argb' => self::AZUL]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::DORADO]],
        ]);

        // Renglones: uno por programa y plan
        foreach ($registros->values() as $i => $r) {
            $fila = $primera + $i;

            $hoja->setCellValue("A{$fila}", is_numeric($r->plan) ? (int) $r->plan : $r->plan);
            $hoja->setCellValue(
                "B{$fila}",
                mb_strtoupper($r->carrera->nombre) . ($r->carrera->clave ? '-' . $r->carrera->clave : '')
            );
            $hoja->setCellValue("C{$fila}", $r->nivel);

            foreach (self::CAMPOS as $j => $campo) {
                $hoja->setCellValue(Coordinate::stringFromColumnIndex(4 + $j) . $fila, (int) $r->{$campo});
            }

            $hoja->setCellValue("M{$fila}", (int) $r->anio);

            $hoja->getStyle("A{$fila}:M{$fila}")->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => $i % 2 === 0 ? self::GRIS_CLARO : self::GRIS],
                ],
                'borders' => $this->bordes(),
            ]);
            $hoja->getStyle("D{$fila}:M{$fila}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $hoja->getStyle("B{$fila}")->getFont()->setBold(true);
        }

        // Totales por columna (fórmulas)
        $hoja->setCellValue("A{$totales}", 'TOTALES');
        $hoja->mergeCells("A{$totales}:C{$totales}");

        for ($j = 0; $j < 9; $j++) {
            $col = Coordinate::stringFromColumnIndex(4 + $j);
            $hoja->setCellValue("{$col}{$totales}", "=SUM({$col}{$primera}:{$col}{$ultima})");
        }

        $hoja->setCellValue("A{$seguimiento}", 'TOTALES DE SEGUIMIENTO');
        $hoja->mergeCells("A{$seguimiento}:C{$seguimiento}");
        $hoja->setCellValue("D{$seguimiento}", "=SUM(D{$totales}:G{$totales})");

        foreach ([$totales, $seguimiento] as $fila) {
            $hoja->getStyle("A{$fila}:C{$fila}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => self::BLANCO]],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::AZUL]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => $this->bordes(),
            ]);
        }

        foreach (["D{$totales}:L{$totales}", "D{$seguimiento}"] as $rango) {
            $hoja->getStyle($rango)->applyFromArray([
                'font' => ['bold' => true, 'size' => 12, 'color' => ['argb' => self::AZUL]],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::DORADO]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => $this->bordes(),
            ]);
        }

        // Estudiantes, sin empleo y sin ubicar (suma de los renglones)
        $bloque = [
            [$estudiantes, 'Estudiantes', 'estudiantes'],
            [$sinEmpleo, 'Sin Empleo', 'sin_empleo'],
            [$sinUbicar, 'Sin Ubicar', 'sin_ubicar'],
        ];

        foreach ($bloque as [$fila, $texto, $campo]) {
            $hoja->setCellValue("A{$fila}", $texto);
            $hoja->mergeCells("A{$fila}:B{$fila}");
            $hoja->setCellValue("C{$fila}", (int) $registros->sum($campo));

            $hoja->getStyle("A{$fila}:C{$fila}")->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::GRIS_CLARO]],
                'borders' => $this->bordes(),
            ]);
            $hoja->getStyle("A{$fila}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $hoja->getStyle("C{$fila}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Totales derivados (fórmulas, igual que en tu Excel)
        $derivados = [
            [$totalUbicados, 'Total Ubicados', "=D{$seguimiento}+C{$estudiantes}+C{$sinEmpleo}", false],
            [$totalSinUbicar, 'Totales Sin Ubicar', "=C{$sinUbicar}", false],
            [$totalEgresados, 'Total Egresados', "=SUM(D{$totalUbicados}:D{$totalSinUbicar})", true],
        ];

        foreach ($derivados as [$fila, $texto, $formula, $oscuro]) {
            $hoja->setCellValue("B{$fila}", $texto);
            $hoja->mergeCells("B{$fila}:C{$fila}");
            $hoja->setCellValue("D{$fila}", $formula);

            $hoja->getStyle("B{$fila}:C{$fila}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => $oscuro ? self::BLANCO : self::AZUL]],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => $oscuro ? self::AZUL : self::DORADO],
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                'borders' => $this->bordes(),
            ]);
            $hoja->getStyle("D{$fila}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => $this->bordes(),
            ]);
        }

        // Nota al pie
        $notaFila = $totalEgresados + 2;
        $hoja->setCellValue(
            "A{$notaFila}",
            'Último registro capturado de cada programa y plan. Generado el ' . now()->format('d/m/Y') . '.'
        );
        $hoja->getStyle("A{$notaFila}")->applyFromArray([
            'font' => ['italic' => true, 'size' => 9, 'color' => ['argb' => 'FF5B6470']],
        ]);

        // Anchos
        $hoja->getColumnDimension('A')->setWidth(8);
        $hoja->getColumnDimension('B')->setWidth(62);
        $hoja->getColumnDimension('C')->setWidth(16);
        for ($j = 0; $j < 9; $j++) {
            $hoja->getColumnDimension(Coordinate::stringFromColumnIndex(4 + $j))->setWidth(13);
        }
        $hoja->getColumnDimension('M')->setWidth(8);
        $hoja->getRowDimension(2)->setRowHeight(22);
    }

    private function nombreHoja(Carrera $carrera, array $usados): string
    {
        $prefijo = Str::before((string) $carrera->clave, '-');

        $base = self::NOMBRES_HOJA[$prefijo]
            ?? Str::limit(str_replace(['\\', '/', '?', '*', '[', ']', ':'], ' ', $carrera->nombre), 28, '');

        $nombre = $base;
        $contador = 2;

        while (in_array($nombre, $usados, true)) {
            $nombre = $base . ' ' . $contador++;
        }

        return $nombre;
    }

    private function bordes(): array
    {
        return [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['argb' => 'FFBFBFBF'],
            ],
        ];
    }
}