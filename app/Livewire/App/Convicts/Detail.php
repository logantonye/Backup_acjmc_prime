<?php

namespace App\Livewire\App\Convicts;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $convict;

    public function mount(int $id)
    {
        $this->authorize('view convicts');

        $this->convict = $this->getConvictsQuery()
            ->with([
                'status',
                'category',
                'offences',
                'image',
                'convictable',
            ])
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.app.convicts.detail');
    }
}
