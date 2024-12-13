<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Inventario;
use App\Models\Ministerio;
use App\Models\Tipo;
use App\Models\Item;
use App\Models\Prestamo;
use App\Models\Ubicacion;
use App\Models\Cliente;
use App\Models\Cuenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;


class EventoController extends Controller
{
    public function index()
    {
        return view('evento.index');
    }

    public function create(Request $request)
    {
        $tipos = Tipo::all();
        $ministerios = Ministerio::all();
        $ubicacions = Ubicacion::all();
        $clientes = Cliente::all();
        $cuentas = Cuenta::all();
        $evento = new Evento();
        $items = Item::all();
        $lista_prestamos_str = '[]';

        $fechaSeleccionada = $request->query('date');
        return view('evento.create', compact('evento', 'tipos', 'ministerios', 'ubicacions', 'clientes', 'cuentas', 'fechaSeleccionada', 'items', 'lista_prestamos_str'));
    }

    public function store(Request $request)
    {
        $id = Auth::id();

        //dd($request->all());
        $request->validate([
            'nombre' => 'required|string|max:255',
            'cliente_id' => 'required|exists:clientes,id',
            'fechahora_ini' => [
                'required',
                'date',
                'after_or_equal:today',
                function ($attribute, $value, $fail) use ($request) {
                    $exists = Evento::where('ubicacion_id', $request->ubicacion)
                        ->where(function ($query) use ($value, $request) {
                            $query->whereBetween('fechahora_ini', [$value, $request->fechahora_fin])
                                ->orWhereBetween('fechahora_fin', [$value, $request->fechahora_fin])
                                ->orWhere(function ($query) use ($value, $request) {
                                    $query->where('fechahora_ini', '<=', $value)
                                        ->where('fechahora_fin', '>=', $request->fechahora_fin);
                                });
                        })->exists();

                    if ($exists) {
                        echo "<script>alert('La ubicación ya está ocupada en el rango de fechas y horas seleccionado.');</script>";
                        $fail('La ubicación ya está ocupada en el rango de fechas y horas seleccionado.');
                    }
                },
            ],
            'fechahora_fin' => 'required|date|after_or_equal:fechahora_ini',
            'cuenta_id' => 'required|exists:cuentas,id',
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'required|string|max:255',
            //\Log::info($request->all());
        ]);

        $evento = new Evento();
        $evento->nombre = $request->nombre;
        $evento->descripcion = $request->descripcion;
        $evento->fechahora_ini = $request->fechahora_ini;
        $evento->fechahora_fin = $request->fechahora_fin;
        $evento->tipo_id = $request->tipo;
        $evento->user_id = $id;
        $evento->ministerio_id = $request->ministerio;
        $evento->cliente_id = $request->cliente_id;
        $evento->ubicacion_id = $request->ubicacion;
        $evento->cuenta_id = $request->cuenta_id;
        $evento->parqueo = $request->parqueo;
        $evento->limpieza = $request->limpieza;
        $evento->banios = $request->banios;
        $evento->encargado = $request->encargado;
        $evento->precio = $request->precio;
        $evento->estado = $request->estado;
        $evento->save();

        //los préstamos son opcionales
        if (isset($request->pinventario) && count($request->pinventario) > 0) {
            foreach ($request->pinventario as $inventario_id) {
                //crea el pŕestamo
                $prestamo = new Prestamo();
                $prestamo->evento_id = $evento->id;
                $prestamo->requerimiento_id = null;
                $prestamo->item_id = $request->item;
                $prestamo->inventario_id = $inventario_id;
                $prestamo->cantidad = 1;
                $prestamo->fechahora_ini = $evento->fechahora_fin;
                $prestamo->fechahora_fin = $evento->fechahora_fin;
                $prestamo->fechahora_devolucion = null;
                $prestamo->estado = $evento->estado;
                $prestamo->save();
                unset($prestamo);
            }
        }

        return redirect()->route('evento.index')->with('success', 'Evento creado exitosamente.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Evento $evento)
    {
        $tipos = Tipo::all();
        $ministerios = Ministerio::all();
        $ubicacions = Ubicacion::all();
        $clientes = Cliente::all();
        $cuentas = Cuenta::all();
        $items = Item::all();
        $prestamos = Prestamo::where('evento_id', $evento->id)->get();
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

        return view('evento.edit', compact('evento', 'tipos', 'ministerios', 'ubicacions', 'clientes', 'cuentas', 'items', 'prestamos', 'lista_prestamos_str'));
    }

    public function update(Request $request, Evento $evento)
    {
        $id = Auth::id();

        $reglas = [
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|exists:tipos,id',
            'precio' => 'required|numeric',
            'fechahora_ini' => [
                'required',
                'date',
                'after_or_equal:today', // NO MOVER DE LA 3ERA POSICION, ya que se usa para ubicarlo
                function ($attribute, $value, $fail) use ($request, $evento) {
                    $exists = Evento::where('ubicacion_id', $request->ubicacion)
                        ->where(function ($query) use ($value, $request) {
                            $query->whereBetween('fechahora_ini', [$value, $request->fechahora_fin])
                                ->orWhereBetween('fechahora_fin', [$value, $request->fechahora_fin])
                                ->orWhere(function ($query) use ($value, $request) {
                                    $query->where('fechahora_ini', '<=', $value)
                                        ->where('fechahora_fin', '>=', $request->fechahora_fin);
                                });
                        })
                        ->where('id', '!=', $evento->id) // Ignora el evento actual
                        ->exists();

                    if ($exists) {
                        echo "<script>alert('La ubicación ya está ocupada en el rango de fechas y horas seleccionado.');</script>";
                        $fail('La ubicación ya está ocupada en el rango de fechas y horas seleccionado.');
                    }
                },
            ],
            'fechahora_fin' => 'required|date|after_or_equal:fechahora_ini',
            'estado' => 'required|string',
        ];

        if (in_array($request->estado, ['REALIZADO', 'REALIZADO CON OBS', 'ANULADO'])) {
            unset($reglas['fechahora_ini'][2]); //esto quita la validacion de fechahora_ini futura
        }

        $request->validate($reglas);

        $evento->nombre = $request->nombre;
        $evento->descripcion = $request->descripcion;
        $evento->fechahora_ini = $request->fechahora_ini;
        $evento->fechahora_fin = $request->fechahora_fin;
        $evento->tipo_id = $request->tipo;
        $evento->user_id = $id;
        $evento->ministerio_id = $request->ministerio;
        $evento->cliente_id = $request->cliente_id;
        $evento->ubicacion_id = $request->ubicacion;
        $evento->cuenta_id = $request->cuenta_id;
        $evento->parqueo = $request->parqueo;
        $evento->limpieza = $request->limpieza;
        $evento->banios = $request->banios;
        $evento->encargado = $request->encargado;
        $evento->precio = $request->precio;
        $evento->estado = $request->estado;

        if(in_array($evento->estado, ['REALIZADO', 'REALIZADO CON OBS'])) {
            $evento->fechahora_devolucion = $request->fechahora_devolucion;
            $evento->descripcion_devolucion = $request->descripcion_devolucion;
        } else {
            $evento->fechahora_devolucion = null;
            $evento->descripcion_devolucion = null;
        }

        $evento->save();

        // o2) revisar prestamo por prestamo, si existe en la lista de prestamos actual omitir, si no existe eliminar
        $lista_prestamos_activa = [];
        $prestamos = Prestamo::where('evento_id', $evento->id)->get();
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
                    $nuevo_prestamo->evento_id = $evento->id;
                    $nuevo_prestamo->requerimiento_id = null;
                    $nuevo_prestamo->item_id = $request->item;
                    $nuevo_prestamo->inventario_id = $inventario_id;
                    $nuevo_prestamo->cantidad = 1;
                    $nuevo_prestamo->fechahora_ini = $evento->fechahora_fin;
                    $nuevo_prestamo->fechahora_fin = $evento->fechahora_fin;
                    $nuevo_prestamo->fechahora_devolucion = null;
                    $nuevo_prestamo->estado = $evento->estado;
                    $nuevo_prestamo->save();
                }
            }
        }

        //seccion de actualización de los pŕestamos
        $prestamos = Prestamo::where('evento_id', $evento->id)->get();
        foreach ($prestamos as $prestamo) {
            $prestamo->estado = $evento->estado;

            if(in_array($evento->estado, ['REALIZADO', 'REALIZADO CON OBS'])) {
                $prestamo->fechahora_devolucion = $request->fechahora_devolucion;
                $prestamo->descripcion_devolucion = $request->descripcion_devolucion;
            } else {
                $prestamo->fechahora_devolucion = null;
                $prestamo->descripcion_devolucion = null;
            }

            $prestamo->save();
        }


        return redirect()->route('evento.index')->with('success','Evento actualizado con exito');
    }

    public function destroy(Evento $evento)
    {
        $evento->delete();
        return redirect()->route('evento.index');
    }


    public function prestamos($id)
    {
        $evento = Evento::find($id);
        $prestamos = $evento->prestamos;
        return view('evento.prestamos', compact('evento', 'prestamos'));
    }

    public function crearPrestamo($evento_id)
    {
        $evento = Evento::find($evento_id);
        $items = Item::all();
        return view('evento.crear-prestamo', compact('evento', 'items'));
    }

    public function storePrestamo($evento_id, Request $request)
    {
        $evento = Evento::find($evento_id);
        $prestamo = new Prestamo();
        $prestamo->evento_id = $evento_id;
        $prestamo->requerimiento_id = null;
        $prestamo->item_id = $request->item;
        $prestamo->cantidad = $request->cantidad;
        $prestamo->fechahora_ini = $evento->fechahora_fin;
        $prestamo->fechahora_fin = $evento->fechahora_fin;
        $prestamo->fechahora_devolucion = null;
        $prestamo->estado = $evento->estado;
        $prestamo->save();

        return redirect()->route('evento.listar_prestamos', [$evento_id])->with('success', 'Préstamo agreado correctamente al evento ' . $evento->nombre);
    }

    public function getEventos()
    {
        $eventos = Evento::select('id', 'nombre as title', 'fechahora_ini as start', 'fechahora_fin as end')
            ->get();

        return response()->json($eventos);
    }

    public function editPrestamoEvento($evento_id, $prestamo_id)
    {
        $evento = Evento::findOrFail($evento_id);
        $prestamo = Prestamo::where('evento_id', $evento_id)->findOrFail($prestamo_id);
        $items = Item::all();
        return view('evento.edit-prestamo', compact('evento', 'prestamo', 'items'));
    }

    public function updatePrestamoEvento(Request $request, $evento_id, $prestamo_id)
    {
        $prestamo = Prestamo::where('evento_id', $evento_id)->findOrFail($prestamo_id);
        $evento = Evento::findOrFail($evento_id);
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'cantidad' => 'required|integer|min:1'
        ]);

        $prestamo->item_id = $request->item_id;
        $prestamo->cantidad = $request->cantidad;
        $prestamo->estado = $evento->estado;

        $prestamo->save();
        return redirect()->route('evento.listar_prestamos', $evento_id)
            ->with('success', 'Préstamo actualizado con éxito.');
    }

    public function devolverPrestamo($evento_id, $prestamo_id)
    {
        $evento = Evento::findOrFail($evento_id);
        $prestamo = Prestamo::where('evento_id', $evento_id)->findOrFail($prestamo_id);
        $prestamo->estado = $evento->estado;
        $prestamo->fechahora_devolucion = now();
        $prestamo->save();

        return redirect()->route('evento.listar_prestamos', $evento_id)
            ->with('success', 'Préstamo devuelto correctamente.');
    }


    public function generarPDF($evento_id)
    {
        $evento = Evento::findOrFail($evento_id);
        $pdf = Pdf::loadView('pdf.evento', compact('evento'));
        return $pdf->stream('evento.pdf');
    }
    //reportes por mes 
    public function reportesPorMes(Request $request)
    {
        $mes = $request->get('mes', date('m')); // Mes actual por defecto
        $anio = $request->get('anio', date('Y')); // Año actual por defecto

        $eventos = Evento::whereIn('estado', ['REALIZADO', 'REALIZADO CON OBS'])
            ->whereMonth('created_at', $mes)
            ->whereYear('created_at', $anio)
            ->get();

        return view('reportes.eventos', compact('eventos', 'mes', 'anio'));
    }


}
