<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ministerio;
use App\Models\Evento;


class EstadisticaController extends Controller
{
        public function index(Request $request)
        {
            $anio = $request->query('anio', date('Y')); // Año seleccionado, por defecto el actual
            $mes = $request->query('mes', 'all'); // Mes seleccionado, por defecto "Todos los meses"
        
            $queryEventos = Evento::query();
        
            // Aplicar filtros de año y mes
            $queryEventos->whereYear('fecha_evento', $anio);
        
            if ($mes !== 'all') {
                $queryEventos->whereMonth('fecha_evento', $mes);
            }
        
            $totalMinisterios = Ministerio::count();
            $totalEventos = $queryEventos->count();
        
            $ministeriosPorEventos = Ministerio::withCount(['eventos' => function ($query) use ($anio, $mes) {
                $query->whereYear('fecha_evento', $anio);
        
                if ($mes !== 'all') {
                    $query->whereMonth('fecha_evento', $mes);
                }
            }])
            ->having('eventos_count', '>',0)
            ->orderBy('eventos_count', 'desc')
            ->get();
        
            $eventosPorMes = Evento::selectRaw('MONTH(fecha_evento) as mes, COUNT(*) as total')
                ->whereYear('fecha_evento', $anio)
                ->when($mes !== 'all', function ($query) use ($mes) {
                    $query->whereMonth('fecha_evento', $mes);
                })
                ->groupBy('mes')
                ->orderBy('mes')
                ->get();
        
            // Generar colores dinámicos para el gráfico
            $labels = $ministeriosPorEventos->pluck('nombre')->toArray();
            $values = $ministeriosPorEventos->pluck('eventos_count')->toArray();
            $colors = [];
        
            foreach ($labels as $label) {
                $colors[] = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
            }
        
            return view('estadisticas.index', compact(
                'totalMinisterios',
                'totalEventos',
                'ministeriosPorEventos',
                'eventosPorMes',
                'anio',
                'mes',
                'labels',
                'values',
                'colors'
            ));
        }
}
