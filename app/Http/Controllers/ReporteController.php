<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Evento;
use App\Models\Requerimiento;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    public function generarPDFItems(Request $request)
    {
        $mes = $request->get('mes');
        $anio = $request->get('anio');

        $meses = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre',
        ];
    
        // Obtener el nombre del mes en español
        $mesNombre = $meses[$mes] ?? 'Mes desconocido';
        $mesNombre = ucfirst($mesNombre); // Para poner la primera letra en mayúscula
    
        // Consulta de ítems con totales por tipo y préstamos generales
        $itemsTotales = Item::withCount([
            // Total en requerimientos
            'prestamos as total_requerimientos' => function ($query) use ($mes, $anio) {
                $query->whereHas('requerimiento', function ($query) use ($mes, $anio) {
                    $query->whereMonth('created_at', $mes)
                          ->whereYear('created_at', $anio);
                });
            },
            // Total en eventos
            'prestamos as total_eventos' => function ($query) use ($mes, $anio) {
                $query->whereHas('evento', function ($query) use ($mes, $anio) {
                    $query->whereMonth('created_at', $mes)
                          ->whereYear('created_at', $anio);
                });
            }
        ])
        ->get()
        ->map(function ($item) {
            return [
                'nombre' => $item->nombre,
                'total_requerimientos' => $item->total_requerimientos ?? 0,
                'total_eventos' => $item->total_eventos ?? 0,
                'total' => ($item->total_requerimientos ?? 0) + ($item->total_eventos ?? 0),
            ];
        })
        ->filter(function ($item) {
            return $item['total'] > 0; // Filtrar ítems con al menos un uso
        });
    
        // Generar PDF
        $pdf = PDF::loadView('reportes.pdf.items-mas-usados', compact('itemsTotales', 'mesNombre', 'anio'));
        return $pdf->stream('reporte-items-mas-usados.pdf');
    }
    


    public function generarPDFEventos(Request $request)
    {
        $mes = $request->get('mes');
        $anio = $request->get('anio');

        $meses = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre',
        ];
    
        // Obtener el nombre del mes en español
        $mesNombre = $meses[$mes] ?? 'Mes desconocido';
        $mesNombre = ucfirst($mesNombre); // Para poner la primera letra en mayúscula

        // Consulta de datos
        $eventos = Evento::whereIn('estado', ['REALIZADO', 'REALIZADO CON OBS'])
            ->whereMonth('fechahora_ini', $mes)
            ->whereYear('fechahora_ini', $anio)
            ->with(['cliente', 'user']) // Relaciones necesarias para evitar problemas de N+1
            ->get();

        // Generar PDF
        $pdf = Pdf::loadView('reportes.pdf.eventos', compact('eventos', 'mesNombre', 'anio'));
        return $pdf->stream('reporte-eventos.pdf');
    }

    public function generarPDFRequerimientos(Request $request)
    {
        $mes = $request->get('mes');
        $anio = $request->get('anio');

        $meses = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre',
        ];
    
        // Obtener el nombre del mes en español
        $mesNombre = $meses[$mes] ?? 'Mes desconocido';
        $mesNombre = ucfirst($mesNombre); // Para poner la primera letra en mayúscula

        // Consulta de datos
        $requerimientos = Requerimiento::whereIn('estado', ['REALIZADO', 'REALIZADO CON OBS'])
            ->whereMonth('fechahora_ini', $mes)
            ->whereYear('fechahora_ini', $anio)
            ->with(['cliente', 'user']) // Relaciones necesarias para evitar problemas de N+1
            ->get();

        // Generar PDF
        $pdf = Pdf::loadView('reportes.pdf.requerimientos', compact('requerimientos', 'mesNombre', 'anio'));
        return $pdf->stream('reporte-requerimientos.pdf');
    }
}
