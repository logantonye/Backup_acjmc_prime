<?php

namespace App\Livewire\App\DppInformationFiled;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $information;

    public function mount(int $id)
    {
        abort_if(Auth::user()->cannot('view dpp legal advice')
            && Auth::user()->cannot('send dpp legal advice'), 403);

        if (Auth::user()->can('send dpp legal advice')) {
            $query = Auth::user()->profile->dppInformationFiles();
        } else {
            $query = $this->getDppInformationFiledQuery();
        }
        $this->information = $query->with(['suspects', 'fileable'])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.dpp-information-filed.detail');
    }
}
