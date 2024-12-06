<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Ubicacion;

class UbicacionsIndex extends Component
{
    public function render()
    {
        $ubicacions = Ubicacion::all();
        return view('livewire.admin.ubicacions-index', compact('ubicacions'));
    }
}
