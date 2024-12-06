<?php

namespace App\Livewire\Admin;

use App\Models\Evento;
use Livewire\Component;

class EventosIndex extends Component
{
    public function render()
    {
        $eventos = Evento::all();
        return view('livewire.admin.eventos-index', compact('eventos'));
    }
}
