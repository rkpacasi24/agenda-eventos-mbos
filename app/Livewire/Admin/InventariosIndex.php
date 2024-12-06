<?php

namespace App\Livewire\Admin;

use App\Models\Inventario;
use Livewire\Component;

class InventariosIndex extends Component
{
    public function render()
    {
        $inventarios = Inventario::all();
        return view('livewire.admin.inventarios-index', compact('inventarios'));
    }
}
