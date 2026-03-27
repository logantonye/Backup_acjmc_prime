<?php

namespace App\Livewire\App\InformationFiled;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $information;

    public function mount(int $id)
    {
        abort_if(Auth::user()->cannot('view case file')
            && Auth::user()->cannot('receive case file'), 403);

        if (Auth::user()->can('receive case file')) {
            $query = Auth::user()->profile->informationFiles();
        } else {
            $query = $this->getInformationFiledQuery();
        }
        $this->information = $query
            ->with(['parties'])->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.information-filed.detail');
    }
}
