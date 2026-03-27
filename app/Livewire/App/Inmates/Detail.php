<?php

namespace App\Livewire\App\Inmates;

use App\Concerns\AccessControl;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $inmate;

    public function mount(int $id)
    {
        $this->authorize('view inmates');
        $this->inmate = $this->getInmatesQuery()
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
        return view('livewire.app.inmates.detail');
    }
}
