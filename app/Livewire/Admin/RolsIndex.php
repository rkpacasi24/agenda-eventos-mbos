<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Rol;

class RolsIndex extends Component
{
    public function render()
    {
        $rols = Rol::all();
        return view('livewire.admin.rols-index', compact('rols'));
    }
}
