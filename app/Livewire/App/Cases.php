<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Cases extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view cases');
    }

    #[Computed()]
    public function cases()
    {
        return $this->getCasesQuery()
            ->with(['category', 'status', 'bailStatus'])
            ->get();
    }

    public function render()
    {
        return view('livewire.app.cases');
    }
}
