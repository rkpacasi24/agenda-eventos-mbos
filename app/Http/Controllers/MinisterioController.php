<?php

namespace App\Http\Controllers;
use App\Models\Ministerio;
use Illuminate\Http\Request;

class MinisterioController extends Controller
{
    public function index()
    {
        $ministerios = Ministerio::all();
        return view('adicionales.ministerios.index', compact('ministerios'));
        
    }

    public function create()
    {
        return view('adicionales.ministerios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        Ministerio::create($request->all());
        return redirect()->route('adicionales.ministerios.index')->with('success', 'Ministerio creado con éxito.');
    }

    public function edit(Ministerio $ministerio)
    {
        return view('adicionales.ministerios.edit', compact('ministerio'));
    }

    public function update(Request $request, Ministerio $ministerio)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $ministerio->update($request->all());
        return redirect()->route('adicionales.ministerios.index')->with('success', 'Ministerio actualizado con éxito.');
    }

    public function destroy(Ministerio $ministerio)
    {
        $ministerio->delete();
        return redirect()->route('adicionales.ministerios.index')->with('success', 'Ministerio eliminado con éxito.');
    }
    
}
