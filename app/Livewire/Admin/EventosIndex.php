<?php

namespace App\Livewire\Admin;

use App\Models\Evento;
use Livewire\Component;

class EventosIndex extends Component
{
    public $mostrarActivos = false; // Controla si se muestran activos o todos
    public $eventos;

    public function mount()
    {
        $this->eventos = Evento::all(); // Cargar todos los eventos al inicio
    }

    public function toggleActivos()
    {
        $this->mostrarActivos = !$this->mostrarActivos;

        // Filtrar eventos dependiendo del estado
        if ($this->mostrarActivos) {
            $this->eventos = Evento::where('estado', '!=', 'ANULADO')->get();
        } else {
            $this->eventos = Evento::all();
        }

        // Emitir evento para actualizar el texto del botón
        $this->emit('toggleButtonText', $this->mostrarActivos);
    }

    public function render()
    {
        return view('livewire.admin.eventos-index', [
            'eventos' => $this->eventos, // Pasar eventos dinámicos
        ]);
    }
}

