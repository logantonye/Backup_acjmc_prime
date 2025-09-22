<?php

namespace App\Livewire\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class CaseLinker extends Component
{
    public array $cases = [];

    public string $label = 'Link Cases';

    public string $eventPrefix = 'cases';

    public function mount(array $cases = [], string $label = 'Link Cases', string $eventPrefix = 'cases')
    {
        $this->cases = $cases;
        $this->label = $label;
        $this->eventPrefix = $eventPrefix;
    }

    #[On('cases-updated')]
    public function updateCases($cases, $eventPrefix = 'cases')
    {
        if ($eventPrefix === $this->eventPrefix) {
            $this->cases = $cases;
        }
    }

    public function removeCase(int $key)
    {
        $this->dispatch($this->eventPrefix . '-removed', $key);
        $this->cases = collect($this->cases)->forget($key)->values()->toArray();
    }

    public function render()
    {
        return view('livewire.components.case-linker');
    }
}
