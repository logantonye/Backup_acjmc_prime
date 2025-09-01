<?php

namespace App\Livewire\App;

use Livewire\Component;

class Dashboard extends Component
{
    public $title = 'Dashboard';

    public function render()
    {
        return view('livewire.app.dashboard');
    }
}
