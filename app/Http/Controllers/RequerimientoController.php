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
        $requerimiento->fechahora_ini = new \DateTime($requerimiento->fechahora_ini); 
        $requerimiento->fechahora_fin = new \DateTime($requerimiento->fechahora_fin);
        return view('requerimiento.edit',compact('requerimiento', 'clientes','cuentas'));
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
        $requerimiento->save();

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
        $prestamo->evento_id = null;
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
        // return $pdf->download('evento.pdf'); // Para descargar directamente
    }  

    

}
