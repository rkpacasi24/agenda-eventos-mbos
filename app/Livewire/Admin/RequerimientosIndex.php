<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Requerimiento;

class RequerimientosIndex extends Component
{
    public function render()
    {
        $requerimientos = Requerimiento::All(); 
        return view('livewire.admin.requerimientos-index', compact('requerimientos'));
    }
}
