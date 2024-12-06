<?php

namespace App\Http\Controllers;

use App\Models\Cuenta;
use Illuminate\Http\Request;

class CuentaController extends Controller
{
    public function index()
    {
        $cuentas = Cuenta::all();
        return view('adicionales.cuentas.index', compact('cuentas'));
    }

    public function create()
    {
        return view('adicionales.cuentas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nrocuenta' => 'required|string|max:20',
        ]);

        Cuenta::create($request->all());
        return redirect()->route('adicionales.cuentas.index')->with('success', 'Cuenta Bancaria creada con éxito.');
    }

    public function edit(Cuenta $cuenta)
    {
        return view('adicionales.cuentas.edit', compact('cuenta'));
    }

    public function update(Request $request, Cuenta $cuenta)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nrocuenta' => 'required|string|max:20',
        ]);

        $cuenta->update($request->all());
        return redirect()->route('adicionales.cuentas.index')->with('success', 'Cuenta Bancaria actualizada con éxito.');
    }

    public function destroy(Cuenta $cuenta)
    {
        $cuenta->delete();
        return redirect()->route('adicionales.cuentas.index')->with('success', 'Cuenta Bancaria eliminada con éxito.');
    }
}
