<?php

namespace App\Livewire\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class ConvictLinker extends Component
{
    public array $convicts = [];

    public function mount(array $convicts = [])
    {
        $this->convicts = $convicts;
    }

    #[On('convicts-updated')]
    public function updateConvicts($convicts)
    {
        // Add new convicts without duplicates
        foreach ($convicts as $convict) {
            $exists = collect($this->convicts)->contains('id', $convict['id']);
            if (! $exists) {
                $this->convicts[] = $convict;
            }
        }
    }

    #[On('convict-created-broadcast')]
    public function refreshLinkedConvicts($convictData)
    {
        // Add the new convict to the linked convicts automatically
        $this->convicts[] = $convictData;
    }

    public function removeConvict(int $key)
    {
        unset($this->convicts[$key]);
        $this->convicts = array_values($this->convicts);
        $this->dispatch('convicts-updated', $this->convicts);
    }

    public function render()
    {
        return view('livewire.components.convict-linker');
    }
}
