<?php

namespace App\Livewire\Admin;

use App\Models\Evento;
use Livewire\Component;

class ReportesIndex extends Component
{
    public function render()
    {
        $eventos = Evento::all();
        return view('livewire.admin.reportes-index', compact('eventos'));
    }
}
