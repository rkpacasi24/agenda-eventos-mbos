<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Item;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index()
    {
        $inventarios = Inventario::with('item')->get();
        return view('productos.inventario.index', compact('inventarios'));
    }

    public function create()
    {
        $items = Item::all();
        return view('productos.inventario.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'codigo' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'required|string|max:255'
        ]);

        Inventario::create($request->all());

        return redirect()->route('productos.inventario.index')->with('success', 'Inventario creado exitosamente.');
    }

    public function edit(Inventario $inventario)
    {
        $items = Item::all();
        return view('productos.inventario.edit', compact('inventario', 'items'));
    }

    public function update(Request $request, Inventario $inventario)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'codigo' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'required|string|max:255'
        ]);

        $inventario->update($request->all());

        return redirect()->route('productos.inventario.index')->with('success', 'Inventario actualizado exitosamente.');
    }

    public function destroy(Inventario $inventario)
    {
        $inventario->delete();
        return redirect()->route('productos.inventario.index')->with('success', 'Inventario eliminado.');
    }

    public function getInventarios(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
        ]);
        $inventarios = Inventario::where('item_id', $request->item_id)->get();
        return response()->json([
            'data' => $inventarios,
        ]);
    }

    public function data($item_id)
    {
        $inventario = Inventario::where('item_id', $item_id)->where('estado', 'DISPONIBLE')->get();
        $item = Item::find($item_id);
        //dd($inventario);

        return response()->json([
            'data' => $inventario,
            'item' => $item,
        ]);
    }

    public function getInventariosByItem($item_id)
    {
        $item = Item::find($item_id);
        $inventarios = Inventario::where('item_id', $item_id)->get();

        return response()->json($inventarios->map(function ($inventario) use ($item) {
            return [
                'id' => $inventario->id,
                'item_id' => $inventario->item_id,
                'nombre_item' => $item->nombre,
                'nombre' => $inventario->nombre,
                'estado' => $inventario->estado,
                'cantidad' => $inventario->cantidad,
            ];
        }));
    }

}
