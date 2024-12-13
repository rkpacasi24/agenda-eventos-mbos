<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    public function index()
    {
        $rols = Rol::all();
        return view('rols.index', compact('rols'));
    }

    public function create()
    {
        return view('rols.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:500',
        ]);

        Rol::create($request->all());

        return redirect()->route('rols.index')->with('success', 'Rol creado exitosamente.');
    }

    public function show(Rol $rol)
    {
        return view('rols.show', compact('rol'));
    }

    public function edit(Rol $rol)
    {
        return view('rols.edit', compact('rol'));
    }

    public function update(Request $request, Rol $rol)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:500',
        ]);

        $rol->update($request->all());

        return redirect()->route('rols.index')->with('success', 'Rol actualizado exitosamente.');
    }

    public function destroy(Rol $rol)
    {
        $rol->delete();

        return redirect()->route('rols.index')->with('success', 'Rol eliminado exitosamente.');
    }
}
