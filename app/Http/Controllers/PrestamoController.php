<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Item;
use App\Models\Prestamo;
use App\Models\Requerimiento;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index()
    {
        $prestamos = Prestamo::all();
        //ini_set("display_errors", true);
        //error_reporting(E_ALL);
        

        return view('prestamo.index', compact('prestamos'));
    }

    public function create()
    {
        return view('prestamo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'evento_id' => 'nullable|exists:eventos,id',
            'item_id' => 'required|exists:items,id',
            'requerimiento_id' => 'nullable|exists:requerimientos,id',
            'cantidad' => 'required|integer',
            'fechahora_ini' => 'required|date',
            'fechahora_fin' => 'required|date',
            'fechahora_devolucion' => 'required|date',
            'estado' => 'required|string|max:14'
        ]);

        $prestamo = new Prestamo($request->all());
        $prestamo->save();

        return redirect()->route('prestamo.index')->with('success', 'Préstamo creado correctamente.');
    }

    public function show(Prestamo $prestamo)
    {
        return view('prestamo.show', compact('prestamo'));
    }

    public function edit(Prestamo $prestamo)
    {
        return view('prestamo.edit', compact('prestamo'));
    }

    public function update(Request $request, Prestamo $prestamo)
    {
        $request->validate([
            'evento_id' => 'nullable|exists:eventos,id',
            'item_id' => 'required|exists:items,id',
            'requerimiento_id' => 'nullable|exists:requerimientos,id',
            'cantidad' => 'required|integer',
            'fechahora_ini' => 'required|date',
            'fechahora_fin' => 'required|date',
            'fechahora_devolucion' => 'required|date',
            'estado' => 'required|string|max:14'
        ]);

        $prestamo->update($request->all());
        return redirect()->route('prestamo.index')->with('success', 'Préstamo actualizado correctamente.');
    }

    public function destroy(Prestamo $prestamo)
    {
        $prestamo->delete();
        return redirect()->route('prestamo.index')->with('success', 'Préstamo eliminado correctamente.');
    }
    // Método para mostrar préstamos relacionados con un evento específico
    public function indexEvento(Evento $evento) {
        return view('prestamo.index', ['evento' => $evento]);
    }

    // Método para mostrar préstamos relacionados con un requerimiento específico
    public function indexRequerimiento(Requerimiento $requerimiento) {
        return view('prestamo.index', ['requerimiento' => $requerimiento]);
    }
}
