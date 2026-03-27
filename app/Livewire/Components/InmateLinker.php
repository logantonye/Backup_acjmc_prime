<?php

namespace App\Livewire\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class InmateLinker extends Component
{
    public array $inmates = [];

    public function mount(array $inmates = [])
    {
        $this->inmates = $inmates;
    }

    #[On('inmates-updated')]
    public function updateInmates($inmates)
    {
        // Add new inmates without duplicates
        foreach ($inmates as $inmate) {
            $exists = collect($this->inmates)->contains('id', $inmate['id']);
            if (! $exists) {
                $this->inmates[] = $inmate;
            }
        }
    }

    #[On('inmate-created-broadcast')]
    public function refreshLinkedInmates($inmateData)
    {
        // Add the new inmate to the linked inmates automatically
        $this->inmates[] = $inmateData;
    }

    public function removeInmate(int $key)
    {
        unset($this->inmates[$key]);
        $this->inmates = array_values($this->inmates);
        $this->dispatch('inmates-updated', $this->inmates);
    }

    public function render()
    {
        return view('livewire.components.inmate-linker');
    }
}
