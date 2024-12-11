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
    public function index()
    {
        $totalEventos = Evento::count();
        $totalRequerimientos = Requerimiento::count();
        $ministeriosTotales = Ministerio::count();
        $ingresosRequerimientos = Requerimiento::sum('precio');
        $ingresosEventos = Evento::sum('precio'); 
        $ingresosTotales = $ingresosRequerimientos + $ingresosEventos;

        $totalPrestamosRequerimientos = Prestamo::whereHas('requerimiento')->count();
        $totalPrestamosEventos = Prestamo::whereHas('evento')->count();
        $itemsMasUsados = $totalPrestamosRequerimientos + $totalPrestamosEventos;
        return view('estadistica.index', compact('totalEventos', 'totalRequerimientos', 'itemsMasUsados', 'ingresosTotales'));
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


    public function getAmbientesMasUsados()
    {
        $ambientes = Ubicacion::select('nombre', DB::raw('COUNT(*) as total'))
            ->join('eventos', 'ubicaciones.id', '=', 'eventos.ubicacion_id')
            ->groupBy('ubicaciones.id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return response()->json($ambientes);
    }
    public function getMinisteriosMasUsados()
    {
        $ministerios = Ministerio::select('nombre', DB::raw('COUNT(*) as total'))
            ->join('requerimientos', 'ministerios.id', '=', 'requerimientos.ministerio_id')
            ->groupBy('ministerios.id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return response()->json($ministerios);
    }

}
