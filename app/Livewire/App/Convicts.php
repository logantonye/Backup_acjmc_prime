<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\ConvictCategory;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Convicts extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view convicts');
    }

    #[Computed()]
    public function convicts()
    {
        return $this->getConvictsQuery()
            ->with(['offences', 'category'])->get();
    }

    #[Computed()]
    public function categories()
    {
        return ConvictCategory::all(['name']);
    }

    public function render()
    {
        return view('livewire.app.convicts');
    }
}
