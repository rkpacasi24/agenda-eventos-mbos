<?php

namespace App\Livewire\Admin;
use App\Livewire\Requerimiento;
use App\Models\Prestamo;
use Livewire\Component;


class PrestamosIndex extends Component
{
    public $evento;
    public $requerimiento;
    public function mount($evento = null, $requerimiento = null)
    {
        //$this->evento = $evento;
        //$this->requerimiento = $requerimiento;
        //dd("por aqui se monta");
    }

    public function render()
    {
        $query = Prestamo::query();

        if ($this->evento) {
            $query->where('evento_id', $this->evento);
        }

        if ($this->requerimiento) {
            $query->where('requerimiento_id', $this->requerimiento);
        }

        $prestamos = $query->with(['evento', 'item'])->get();

        return view('livewire.admin.prestamos-index', compact('prestamos'));
    }
    
}
