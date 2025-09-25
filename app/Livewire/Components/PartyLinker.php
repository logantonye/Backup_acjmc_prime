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

    #[On('parties-list')]
    public function partiesLoaded($parties)
    {
        $this->parties = [];
        foreach ($parties as $party) {
            $this->parties[$party['id']] = $party;
        }
    }

    #[On('parties-updated')]
    public function updateParties($parties)
    {
        // Add new parties without duplicates
        foreach ($parties as $party) {
            $exists = collect($this->parties)->contains('id', $party['id']);
            if (! $exists) {
                $this->parties[] = $party;
            }
        }
    }

    #[On('party-created-broadcast')]
    public function refreshLinkedParties($partyData)
    {
        // Add the new party to the linked parties automatically
        $this->parties[] = $partyData;
    }

    public function removeParty(int $key)
    {
        unset($this->parties[$key]);
        $this->parties = array_values($this->parties);
        $this->dispatch('parties-updated', $this->parties);
    }

    public function render()
    {
        return view('livewire.components.party-linker');
    }
}
