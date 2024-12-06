<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Cuenta;

class CuentasIndex extends Component
{
    public function render()
    {
        $cuentas = Cuenta::all();
        return view('livewire.admin.cuentas-index', compact('cuentas'));
    }
}
