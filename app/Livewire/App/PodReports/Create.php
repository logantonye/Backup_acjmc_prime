<?php

namespace App\Livewire\App\PodReports;

use App\Models\User;
use Livewire\Component;
use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;

class Create extends Component
{
    use AccessControl;

    public function mount()
    {
        $this->authorize('create pod report');
    }

    #[Computed()]
    public function recipients()
    {
        $query = User::query();
        foreach ($this->getAccessControlModels('create report') as $item) {
            $query->orWhere('profileable_type', $item);
        }
        return $query->get()->map(fn($user) => [
            'id' => $user->id,
            'name' => $user->profile->fullName(),
        ])->toArray();
    }

    public function render()
    {
        return view('livewire.app.pod-reports.create');
    }
}
