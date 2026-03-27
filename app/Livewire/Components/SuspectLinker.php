<?php

namespace App\Livewire\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class SuspectLinker extends Component
{
    public array $suspects = [];

    public function mount($suspects = [])
    {
        $this->suspects = $suspects;
    }

    #[On('suspects-list')]
    public function loadSuspects($suspects)
    {
        $this->suspects = [];
        foreach ($suspects as $suspect) {
            $this->suspects[$suspect['id']] = $suspect;
        }
    }

    #[On('suspects-updated')]
    public function updateSuspects($suspects)
    {
        $this->suspects = [];
        foreach ($suspects as $suspect) {
            $this->suspects[$suspect['id']] = $suspect;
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
