<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Component;

class NonCustodialConvictsReport extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('generate non custodial convicts report');
    }

    public function render()
    {
        return view('livewire.app.non-custodial-convicts-report');
    }
}
