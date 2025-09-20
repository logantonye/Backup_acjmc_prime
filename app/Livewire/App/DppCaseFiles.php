<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DppCaseFiles extends Component
{
    public $type;

    public function mount(string $type)
    {
        abort_if(($type != 'sent') && ($type != 'received'), 404);
        abort_unless(Auth::user()->can('send dpp case file') || Auth::user()->can('receive dpp case file'), 403);
    }
    public function render()
    {
        return view('livewire.app.dpp-case-files');
    }
}
