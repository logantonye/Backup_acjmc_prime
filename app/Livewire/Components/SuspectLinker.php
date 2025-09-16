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
        // Add new suspects without duplicates
        foreach ($suspects as $suspect) {
            $exists = collect($this->suspects)->contains('id', $suspect['id']);
            if (! $exists) {
                $this->suspects[] = $suspect;
            }
        }
    }

    #[On('suspect-created-broadcast')]
    public function refreshLinkedSuspects($suspectData)
    {
        // Add the new suspect to the linked suspects automatically
        $this->suspects[] = $suspectData;
    }

    public function removeSuspect(int $key)
    {
        unset($this->suspects[$key]);
        $this->suspects = array_values($this->suspects);
        $this->dispatch('suspects-updated', $this->suspects);
    }

    public function render()
    {
        return view('livewire.components.suspect-linker');
    }
}
