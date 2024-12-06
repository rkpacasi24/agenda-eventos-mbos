<?php

namespace App\Livewire\Admin;

use App\Models\Item;
use Livewire\Component;

class ItemsIndex extends Component
{
    public function render()
    {
        $items = Item::all();
        return view('livewire.admin.items-index', compact('items'));
    }
}
