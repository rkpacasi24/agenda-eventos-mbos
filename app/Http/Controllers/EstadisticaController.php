<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ministerio;
use App\Models\Evento;
use App\Models\Prestamo;
use App\Models\Ubicacion;
use App\Models\Cliente;
use App\Models\Requerimiento;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

class EstadisticaController extends Controller
{
    public function index(Request $request)
    {
        $anio = $request->query('anio', date('Y')); 
        $mes = $request->query('mes', 'all'); 
    
        // Consultar eventos con los filtros aplicados
        $queryEventos = Evento::query();
        $queryEventos->whereYear('fechahora_ini', $anio);
    
        if ($mes !== 'all') {
            $queryEventos->whereMonth('fechahora_ini', $mes);
        }
    
        // Totales generales
        $totalEventos = $queryEventos->whereIn('estado', ['REALIZADO', 'REALIZADO CON OBS'])->count();
        $totalRequerimientos = Requerimiento::whereIn('estado', ['REALIZADO', 'REALIZADO CON OBS'])->count();
        $ministeriosTotales = Ministerio::count();
        $ingresosRequerimientos = Requerimiento::sum('precio');
        $ingresosEventos = Evento::sum('precio'); 
        $ingresosTotales = $ingresosRequerimientos + $ingresosEventos;
    
        $totalPrestamosRequerimientos = Prestamo::whereHas('requerimiento')->count();
        $totalPrestamosEventos = Prestamo::whereHas('evento')->count();
        $itemsMasUsados = $totalPrestamosRequerimientos + $totalPrestamosEventos;
    
        // Obtener ministerios y contar eventos asociados con filtros de año y mes
        $ministeriosPorEventos = Ministerio::withCount(['eventos' => function ($query) use ($anio, $mes) {
            $query->whereYear('fechahora_ini', $anio);
    
            if ($mes !== 'all') {
                $query->whereMonth('fechahora_ini', $mes);
            }
        }])
        ->having('eventos_count', '>', 0)
        ->orderBy('eventos_count', 'desc')
        ->get();
    
        // Determinar el ministerio con más eventos
        $ministerioConMasEventos = $ministeriosPorEventos->first();
    
        // Datos para el gráfico
        $labels = $ministeriosPorEventos->pluck('nombre')->toArray();
        $values = $ministeriosPorEventos->pluck('eventos_count')->toArray();
    
        // Generar colores dinámicos para el gráfico
        $colors = [];
        foreach ($labels as $label) {
            $colors[] = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
        }
    
        return view('estadistica.index', compact(
            'totalEventos',
            'totalRequerimientos',
            'ministeriosTotales',
            'ingresosTotales',
            'itemsMasUsados',
            'labels',
            'values',
            'colors',
            'anio',
            'mes',
            'ministeriosPorEventos',
            'ministerioConMasEventos'
        ));
    }

    public function getIngresosPorMes()
    {
        $ingresos = Requerimiento::selectRaw('MONTH(created_at) as mes, SUM(precio) as total')
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        return response()->json($ingresos);
    }
    public function getItemsMasUsados(Request $request)
    {
        $mes = $request->input('mes', date('m')); // Valor por defecto: mes actual
        $anio = $request->input('anio', date('Y')); // Valor por defecto: año actual

        $itemsRequerimientos = Item::withCount(['prestamos as total_requerimientos' => function ($query) use ($mes, $anio) {
            $query->whereHas('requerimiento', function ($subQuery) use ($mes, $anio) {
                $subQuery->whereYear('created_at', $anio)
                        ->whereMonth('created_at', $mes);
            });
        }])->get();

        $itemsEventos = Item::withCount(['prestamos as total_eventos' => function ($query) use ($mes, $anio) {
            $query->whereHas('evento', function ($subQuery) use ($mes, $anio) {
                $subQuery->whereYear('created_at', $anio)
                        ->whereMonth('created_at', $mes);
            });
        }])->get();

        $itemsTotales = $itemsRequerimientos->map(function ($item) use ($itemsEventos) {
            $eventos = $itemsEventos->firstWhere('id', $item->id);
            return [
                'nombre' => $item->nombre,
                'total_requerimientos' => $item->total_requerimientos ?? 0,
                'total_eventos' => $eventos->total_eventos ?? 0,
                'total' => ($item->total_requerimientos ?? 0) + ($eventos->total_eventos ?? 0),
            ];
        });

        $itemsTotales = $itemsTotales->sortByDesc('total')->take(10)->values();

        return view('reportes.items-mas-usados', compact('itemsTotales', 'mes', 'anio'));
    }
    public function estadisticas()
    {
        // Obtener datos necesarios
        $ubicacions = Ubicacion::all()->groupBy('nombre')->map->count(); // Ejemplo: Agrupando y contando ubicaciones
        $ministerios = Ministerio::all()->groupBy('nombre')->map->count(); // Agrupando ministerios

        // Pasar datos a la vista
        return view('estadistica.index', compact('ubicacions', 'ministerios'));
    }


}
