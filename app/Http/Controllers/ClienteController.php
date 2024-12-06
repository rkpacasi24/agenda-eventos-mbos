<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        return view('cliente.index', compact('clientes'));
    }

    public function create()
    {
        return view('cliente.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ci' => 'required|string|max:20|unique:clientes,ci',
            'nombre' => 'required|string|max:255',
            'celular' => 'required|string|max:15',
        ]);
        $id = Auth::id();
        $cliente = new Cliente();
        $cliente->ci = $request->ci;
        $cliente->nombre = $request->nombre;
        $cliente->celular = $request->celular;
        $cliente->save();

        return redirect()->route('cliente.index')->with('success','Cliente creado correctamente');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Cliente $cliente)
    {
        //dd($cliente);
        return view('cliente.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        //exit("pausa");
        //dd($cliente);
        $request->validate([
            'ci' => 'required|string|max:20|unique:clientes,ci,' . $cliente->id,
            'nombre' => 'required|string|max:255',
            'celular' => 'required|string|max:15',
        ]);

        $id = Auth::id();
        $cliente->ci = $request->ci;
        $cliente->nombre = $request->nombre;
        $cliente->celular = $request->celular;
           
        $cliente->save();

        return redirect()->route('cliente.index')->with('success','Cliente creado correctamente');
    }

    public function destroy(Cliente $cliente)
    {
        try {
            $cliente->delete();
            return redirect()->route('cliente.index')->with('success', 'Cliente eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('cliente.index')->with('error', 'No se puede eliminar el cliente porque tiene dependencias.');
        }
    }
}
