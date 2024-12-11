<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('productos.item.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $item = new Item();
        $categorias = Categoria::all();
        return view('productos.item.create',compact('item','categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $item = new Item();
        $item->nombre = $request->nombre;
        $item->cantidad = $request->cantidad;
        $item->categoria_id = $request->categoria;
        $item->descripcion = $request->descripcion;
        $item->estado = true;
        $item->save();

        return redirect()->route('productos.item.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $categorias = Categoria::all();
        return view('productos.item.edit',compact('item','categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $item->nombre = $request->nombre;
        $item->cantidad = $request->cantidad;
        $item->categoria_id = $request->categoria;
        $item->descripcion = $request->descripcion;
        $item->save();

        return redirect()->route('productos.item.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('productos.item.index');
    }

    public function getItemsMasUsados(Request $request)
    {
        $mes = $request->get('mes', date('m')); // Mes actual por defecto
        $anio = $request->get('anio', date('Y')); // Año actual por defecto

        $items = Item::select('items.nombre', DB::raw('COUNT(requerimientos.id) as total'))
            ->join('requerimientos', 'items.id', '=', 'requerimientos.item_id')
            ->whereMonth('requerimientos.created_at', $mes)
            ->whereYear('requerimientos.created_at', $anio)
            ->groupBy('items.id', 'items.nombre')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return view('reportes.items-usados', compact('items', 'mes', 'anio'));
    }

}
