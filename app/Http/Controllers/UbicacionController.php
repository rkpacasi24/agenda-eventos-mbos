<?php

namespace App\Http\Controllers;

use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UbicacionController extends Controller
{
    public function index()
    {
        $ubicacions = Ubicacion::all();
        return view('adicionales.ubicacions.index', compact('ubicacions'));
    }

    public function create()
    {
        return view('adicionales.ubicacions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
        ]);

        Ubicacion::create($request->all());
        return redirect()->route('adicionales.ubicacions.index')->with('success', 'Ubicación creada con éxito.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Ubicacion $ubicacion)
    {
        return view('adicionales.ubicacions.edit', compact('ubicacion'));
    }

    public function update(Request $request, Ubicacion $ubicacion)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
        ]);

        $ubicacion->update($request->all());
        return redirect()->route('adicionales.ubicacions.index')->with('success', 'Ubicación actualizada con éxito.');
    }

     
    public function destroy(Ubicacion $ubicacion)
    {
        $ubicacion->delete();
        return redirect()->route('adicionales.ubicacions.index')->with('success', 'Ubicación eliminada con éxito.');
    }
}
