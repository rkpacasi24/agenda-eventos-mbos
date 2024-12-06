<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Tipo;

class TiposIndex extends Component
{
    public function render()
    {
        $tipos = Tipo::all();
        return view('livewire.admin.tipos-index', compact('tipos'));
    }
}
