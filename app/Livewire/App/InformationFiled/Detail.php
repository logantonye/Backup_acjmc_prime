<?php

namespace App\Livewire\App\InformationFiled;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    public $information;

    public function mount(int $id)
    {
        $this->authorize('receive case file');
        $this->information = Auth::user()->profile->informationFiles()
            ->with(['parties'])->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.information-filed.detail');
    }
}
