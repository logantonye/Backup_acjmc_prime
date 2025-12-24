<?php

namespace App\Livewire\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class CourtCaseLinker extends Component
{
    public array $cases = [];

    public string $label = 'Link Court Cases';

    public string $eventPrefix = 'court-cases';

    public function mount(
        array $cases = [],
        string $label = 'Link Court Cases',
        string $eventPrefix = 'court-cases',
    ) {
        $this->cases = $cases;
        $this->label = $label;
        $this->eventPrefix = $eventPrefix;
    }

    #[On('court-cases-updated')]
    public function updateCases($cases, $eventPrefix = 'court-cases')
    {
        if ($eventPrefix === $this->eventPrefix) {
            $this->cases = $cases;
        }
    }

    public function removeCase(int $key)
    {
        $this->dispatch($this->eventPrefix.'-removed', $key);
        $this->cases = collect($this->cases)->forget($key)->values()->toArray();
    }

    public function render()
    {
        return view('livewire.components.court-case-linker');
    }
}
