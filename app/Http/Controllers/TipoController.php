<?php

namespace App\Http\Controllers;

use App\Models\Tipo;
use Illuminate\Http\Request;


class TipoController extends Controller
{


    public function index()
    {
        $tipos = Tipo::all();
        return view('adicionales.tipos.index', compact('tipos'));
    }

    public function create()
    {
        return view('adicionales.tipos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        Tipo::create($request->all());
        return redirect()->route('adicionales.tipos.index')->with('success', 'Tipo de evento creado con éxito.');
    }



    public function edit(Tipo $tipo)
    {
        return view('adicionales.tipos.edit', compact('tipo'));
    }

    public function update(Request $request, Tipo $tipo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $tipo->update($request->all());
        return redirect()->route('adicionales.tipos.index')->with('success', 'Tipo de Evento actualizado con éxito.');
    }

    public function destroy(Tipo $tipo)
    {
        $tipo->delete();
        return redirect()->route('adicionales.tipos.index')->with('success', 'Tipo de Evento eliminado con éxito.');
    }
}
