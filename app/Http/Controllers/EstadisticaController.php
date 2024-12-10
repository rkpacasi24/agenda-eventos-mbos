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

        return view('estadistica.index', compact('totalEventos', 'ingresosTotales', 'ministeriosTotales', 'totalRequerimientos'));
    }

    public function getIngresosPorMes()
    {
        $ingresos = Requerimiento::selectRaw('MONTH(created_at) as mes, SUM(precio) as total')
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        return response()->json($ingresos);
    }

    public function getItemsMasUsados()
    {
        $items = Item::select('nombre', DB::raw('COUNT(*) as total'))
            ->join('requerimientos', 'items.id', '=', 'requerimientos.item_id')
            ->groupBy('items.id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return response()->json($items);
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
