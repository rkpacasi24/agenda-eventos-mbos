<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Ministerio;

class MinisteriosIndex extends Component
{
    public function render()
{
    $ministerios = Ministerio::all();
    return view('livewire.admin.ministerios-index', compact('ministerios'));
}
}
