<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('rol')->get();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        $rols = Rol::all();
        $user = new User();
        return view('user.create', compact('rols','user'));
    }

    public function store(Request $request)
    {
    
    //  dd($request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'rol_id' => 'required|exists:rols,id', 
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'rol_id' => $request->rol_id,
        ]);

        return redirect()->route('user.index')->with('success', 'Usuario creado con éxito.');
    }

    public function toggleStatus(User $user)
    {
        $user->estado = !$user->estado; // Cambiar el estado (de 1 a 0 o viceversa)
        $user->save();

        return redirect()->route('user.index')->with('success', 'Estado actualizado exitosamente.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id); 
        $rols = Rol::all(); 
        return view('user.edit', compact('user', 'rols'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'rol_id' => 'required|exists:rols,id',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'rol_id' => $request->rol_id,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        return redirect()->route('user.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('user.index')->with('success', 'Usuario eliminado exitosamente.');
    }
}