<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.dist')]
class Practices extends Component
{
    public function render()
    {
        return view('livewire.practices');
    }
}
