<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LegalAdvices extends Component
{
    public function mount()
    {
        abort_if(
            Auth::user()->cannot('send legal advice') && Auth::user()->cannot('forward legal advice') && Auth::user()->cannot('receive legal advice'),
            403
        );
    }

    public function render()
    {
        return view('livewire.app.legal-advices');
    }
}
