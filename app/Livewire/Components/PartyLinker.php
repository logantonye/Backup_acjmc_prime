<?php

namespace App\Livewire\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class PartyLinker extends Component
{
    public array $parties = [];

    public function mount(array $parties = [])
    {
        $this->parties = $parties;
    }

    #[On('parties-updated')]
    public function updateParties($parties)
    {
        $this->parties = $parties;
    }

    public function removeParty(int $key)
    {
        $this->dispatch('party-removed', $key);
        $this->parties = collect($this->parties)->forget($key)->toArray();
    }

    public function render()
    {
        return view('livewire.components.party-linker');
    }
}
