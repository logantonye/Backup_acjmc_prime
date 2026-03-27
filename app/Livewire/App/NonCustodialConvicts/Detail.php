<?php

namespace App\Livewire\App\NonCustodialConvicts;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $convict;

    public function mount(int $id)
    {
        $this->authorize('view non custodial convicts');
        $this->convict = $this->getNonCustodialConvictsQuery()
            ->with([
                'category',
                'status',
                'image',
                'offences',
                'court',
            ])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.non-custodial-convicts.detail');
    }
}
