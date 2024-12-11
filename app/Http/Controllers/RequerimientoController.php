<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cuenta;
use App\Models\Item;
use App\Models\Prestamo;
use App\Models\Inventario;
use App\Models\Requerimiento; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class RequerimientoController extends Controller
{
    public function index()
    {

        return view('requerimiento.index');
    }

    public function create()
    {
        $clientes = Cliente::all();
        $cuentas = Cuenta::all();
        $requerimiento = new Requerimiento();
        $items = Item::all();
        $lista_prestamos_str ='[]';        
        return view('requerimiento.create', compact('requerimiento', 'clientes', 'cuentas','items','lista_prestamos_str'));
    }

    public function store(Request $request)
    {
        $id = Auth::id();

        $validated = $request->validate([
            'descripcion' => 'required|string|max:255',
            'fechahora_ini' => 'required|date|after_or_equal:today',
            'fechahora_fin' => 'required|date|after:fechahora_ini',
            'precio' => 'required|numeric',
            'cliente_id' => 'required|exists:clientes,id',
            'cuenta_id' => 'required|exists:cuentas,id',
            'nrocuenta' => 'required|string|max:50',
        ]);

        $requerimiento = new Requerimiento();
        $requerimiento->descripcion = $request->descripcion;
        $requerimiento->fechahora_ini = new \DateTime($request->fechahora_ini); 
        $requerimiento->fechahora_fin = new \DateTime($request->fechahora_fin);
        $requerimiento->fechahora_devolucion = $request->fechahora_devolucion;
        $requerimiento->cuenta_id = $request->cuenta_id;
        $requerimiento->user_id = $id;
        $requerimiento->cliente_id = $request->cliente_id;
        $requerimiento->precio = $request->precio;
        $requerimiento->estado = $request->estado;
        $requerimiento->save();

        return redirect()->route('requerimiento.index')->with('success','Requerimiento creado con exito.');
    }

    public function show(Requerimiento $requerimiento)
    {
        return view('requerimiento.show', compact('requerimiento'));
    }

    public function edit(Requerimiento $requerimiento)
    {
        $clientes = Cliente::all();
        $cuentas = Cuenta::all();
        $items = Item::all();
        $requerimiento->fechahora_ini = new \DateTime($requerimiento->fechahora_ini); 
        $requerimiento->fechahora_fin = new \DateTime($requerimiento->fechahora_fin);
        $items = Item::all();
        $prestamos = Prestamo::where('requerimiento_id', $requerimiento->id)->get();
        $lista_prestamos = [];
        
        foreach ($prestamos as $prestamo) {
            $pinventario = Inventario::find($prestamo->inventario_id);
            $lista_prestamos[] = [
                'id' => $pinventario->id,
                'item_id' => $pinventario->item_id,
                'nombre_item' => $pinventario->item->nombre,
                'codigo' => $pinventario->codigo,
                'descripcion' => $pinventario->descripcion,
            ];
        }
        $lista_prestamos_str = json_encode($lista_prestamos);
        return view('requerimiento.edit',compact('requerimiento', 'clientes','cuentas','items','prestamos','lista_prestamos_str'));
    }

    public function updatePrestamoRequerimiento(Request $request, $requerimiento_id, $prestamo_id)
{
    $validated = $request->validate([
        'cantidad' => 'required|integer|min:1',
        'estado' => 'required|string',
    ]);

    $prestamo = Prestamo::where('requerimiento_id', $requerimiento_id)
        ->findOrFail($prestamo_id);

    $prestamo->cantidad = $request->cantidad;
    $prestamo->estado = $request->estado;
    $prestamo->save();

    return redirect()
        ->route('requerimiento.prestamos', ['id' => $requerimiento_id])
        ->with('success', 'Préstamo actualizado correctamente.');
}

    public function update(Request $request, Requerimiento $requerimiento)
    {
        $id = Auth::id();
        // Validar los datos del formulario
        $validated = $request->validate([
            'descripcion' => 'required|string|max:255',
            'fechahora_ini' => 'required|date|after_or_equal:today',
            'fechahora_fin' => 'required|date|after:fechahora_ini',
            'precio' => 'required|numeric',
            'cliente_id' => 'required|exists:clientes,id',
            'cuenta_id' => 'required|exists:cuentas,id',
            'estado' => 'required|string',
        ]);

        // Actualizar los datos del requerimiento
        $requerimiento->descripcion = $request->descripcion;
        $requerimiento->fechahora_ini = new \DateTime($request->fechahora_ini); 
        $requerimiento->fechahora_fin = new \DateTime($request->fechahora_fin);
        $requerimiento->precio = $request->precio;
        $requerimiento->cliente_id = $request->cliente_id;
        $requerimiento->cuenta_id = $request->cuenta_id;
        $requerimiento->user_id = $id;
        $requerimiento->estado = $request->estado;

        if(in_array($requerimiento->estado, ['REALIZADO', 'REALIZADO CON OBS'])) {
            $requerimiento->fechahora_devolucion = $request->fechahora_devolucion;
            $requerimiento->descripcion_devolucion = $request->descripcion_devolucion;
        } else {
            $requerimiento->fechahora_devolucion = null;
            $requerimiento->descripcion_devolucion = null;
        }
        $requerimiento->save();

        // o2) revisar prestamo por prestamo, si existe en la lista de prestamos actual omitir, si no existe eliminar
        $lista_prestamos_activa = [];
        $prestamos = Prestamo::where('requerimiento_id', $requerimiento->id)->get();
        foreach ($prestamos as $prestamo) {
            if (in_array($prestamo->inventario_id, $request->pinventario)) {
                $lista_prestamos_activa[] = $prestamo->inventario_id;
            } else {
                //elimina el prestamo que ya no está en la lista
                $prestamo->delete();
            }
        }
        unset($prestamos);

        // luego crear solo los que NO existen
        // los préstamos son opcionales
        if (isset($request->pinventario) && count($request->pinventario) > 0) {
            foreach ($request->pinventario as $inventario_id) {
                if (!in_array($inventario_id, $lista_prestamos_activa)) {
                    //crea el pŕestamo
                    $nuevo_prestamo = new Prestamo();
                    $nuevo_prestamo->requerimiento_id =$requerimiento->id;
                    $nuevo_prestamo->evento_id = null;
                    $nuevo_prestamo->item_id = $request->item;
                    $nuevo_prestamo->inventario_id = $inventario_id;
                    $nuevo_prestamo->cantidad = 1;
                    $nuevo_prestamo->fechahora_ini =$requerimiento->fechahora_fin;
                    $nuevo_prestamo->fechahora_fin =$requerimiento->fechahora_fin;
                    $nuevo_prestamo->fechahora_devolucion = null;
                    $nuevo_prestamo->estado =$requerimiento->estado;
                    $nuevo_prestamo->save();
                }
            }
        }

         //seccion de actualización de los pŕestamos
         $prestamos = Prestamo::where('requerimiento_id', $requerimiento->id)->get();
         foreach ($prestamos as $prestamo) {
             $prestamo->estado = $requerimiento->estado;
 
             if(in_array($requerimiento->estado, ['REALIZADO', 'REALIZADO CON OBS'])) {
                 $prestamo->fechahora_devolucion = $request->fechahora_devolucion;
                 $prestamo->descripcion_devolucion = $request->descripcion_devolucion;
             } else {
                 $prestamo->fechahora_devolucion = null;
                 $prestamo->descripcion_devolucion = null;
             }
 
             $prestamo->save();
         }


        return redirect()->route('requerimiento.index')->with('success','Requerimiento actualizado con exito');
    }

    public function destroy(Requerimiento $requerimiento)
    {
        $requerimiento->delete();
        return redirect()->route('requerimiento.index')->with('success', 'Requerimiento eliminado con éxito.');

    }

    public function prestamos($id)
    {
        $requerimiento = Requerimiento::findOrFail($id);
        $items=Item::all();
        $prestamos = $requerimiento->prestamos; // Relación definida en el modelo
        return view('requerimiento.prestamos', compact('requerimiento', 'prestamos','items'));
    }



    public function crearPrestamo($id){
        
        $requerimiento = Requerimiento::find($id);
        $items = Item::all();
        return view('requerimiento.crear-prestamo', compact('requerimiento', 'items'));
    }

    public function storePrestamo($requerimiento_id, Request $request){

        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'inventario_id' => 'required|array', // Se espera un array de inventarios
            'cantidad' => 'required|integer|min:1',
        ]);

        $requerimiento = Requerimiento::find($requerimiento_id);
        $prestamo = new Prestamo();
        $prestamo->requerimiento_id = null;
        $prestamo->requerimiento_id = $requerimiento_id;
        $prestamo->item_id = $request->item;
        $prestamo->cantidad = $request->cantidad;
        $prestamo->fechahora_ini = $requerimiento->fechahora_fin;
        $prestamo->fechahora_fin = $requerimiento->fechahora_fin;
        $prestamo->fechahora_devolucion = null;
        $prestamo->estado = $requerimiento->estado;
        $prestamo->save();
        
        return redirect()->route('requerimiento.prestamos', [$requerimiento_id])->with('success', 'Préstamo agreado correctamente al requerimiento' . $requerimiento->descripcion);
    }
    public function editPrestamoRequerimiento($requerimiento_id, $prestamo_id)
    {
        $requerimiento = Requerimiento::findOrFail($requerimiento_id);
        $prestamo = Prestamo::where('requerimiento_id', $requerimiento->id)->findOrFail($prestamo_id);
        return view('requerimiento.edit-prestamo', compact('requerimiento', 'prestamo'));
    }
    
    public function generarPDF($id)
    {
        $requerimiento = Requerimiento::with(['cliente', 'prestamos', 'cuenta'])->findOrFail($id);
    
        $pdf = Pdf::loadView('pdf.requerimiento', compact('requerimiento'))->setPaper('A4', 'portrait');
        return $pdf->stream('requerimiento.pdf'); // Para mostrar en el navegador
        // return $pdf->download('requerimiento.pdf'); // Para descargar directamente
    }     
    //reporte por mes 
    public function reportesPorMes(Request $request)
    {
        $mes = $request->get('mes', date('m')); // Mes actual por defecto
        $anio = $request->get('anio', date('Y')); // Año actual por defecto

        $requerimientos = Requerimiento::whereIn('estado', ['REALIZADO', 'REALIZADO CON OBS'])
            ->whereMonth('created_at', $mes)
            ->whereYear('created_at', $anio)
            ->get();

        return view('reportes.requerimientos', compact('requerimientos', 'mes', 'anio'));
    }
}
