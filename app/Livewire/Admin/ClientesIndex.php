<?php

namespace App\Livewire\Admin;

use App\Models\Cliente;
use Livewire\Component;

class ClientesIndex extends Component
{
    public function render()
    {
        $clientes = Cliente::all();
        return view('livewire.admin.clientes-index', compact('clientes'));
    }
}
