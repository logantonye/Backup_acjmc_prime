<?php

namespace App\Livewire\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class SuspectLinker extends Component
{
    public array $suspects = [];

    public function mount(array $suspects = [])
    {
        $this->suspects = $suspects;
    }

    #[On('suspects-updated')]
    public function updateSuspects($suspects)
    {
        $this->suspects = $suspects;
    }

    public function removeSuspect(int $key)
    {
        $this->dispatch('suspect-removed', $key);
        $this->suspects = collect($this->suspects)->forget($key)->toArray();
    }

    public function render()
    {
        return view('livewire.components.suspect-linker');
    }
}
