<?php

namespace App\Livewire\App;

use App\Concerns\AccessControl;
use App\Models\HistoryCategory;
use Livewire\Attributes\Computed;
use Livewire\Component;

class History extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('view history');
    }

    #[Computed]
    public function histories()
    {
        return $this->getHistoriesQuery()
            ->with(['category'])
            ->latest()->paginate(10);
    }

    #[Computed()]
    public function categories()
    {
        return HistoryCategory::all();
    }

    public function render()
    {
        return view('livewire.app.history');
    }
}
