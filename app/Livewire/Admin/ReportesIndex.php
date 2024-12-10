<?php

namespace App\Livewire\Admin;

use App\Models\Evento;
use Livewire\Component;

class EstadisticasIndex extends Component
{
    public function render()
    {
        $eventos = Evento::all();
        return view('livewire.admin.estadisticas-index', compact('eventos'));
    }
}
