<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.dist')]
class Practices extends Component
{
    public function render()
    {
        return view('livewire.practices');
    }
}
