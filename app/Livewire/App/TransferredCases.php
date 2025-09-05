<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class TransferredCases extends Component
{
    #[Computed()]
    public function complaints()
    {
        return Auth::user()->profile->transferred()
            ->with(['status', 'offences', 'owner', 'from'])
            ->get();
    }

    public function render()
    {
        return view('livewire.app.transferred-cases');
    }
}
