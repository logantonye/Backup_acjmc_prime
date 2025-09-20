<?php

namespace App\Livewire\App\DppCaseFiles;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Detail extends Component
{
    public $file;

    public function mount(int $id)
    {
        abort_unless(Auth::user()->can('send dpp case file') || Auth::user()->can('receive dpp case file'), 403);
        $this->file = Auth::user()->profile->dppCaseFiles()
            ->with(['suspects'])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.dpp-case-files.detail');
    }
}
