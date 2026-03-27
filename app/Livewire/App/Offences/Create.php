<?php

namespace App\Livewire\App\Offences;

use App\Models\Offence;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Validate(['required', 'unique:offences,name'])]
    public string $name;

    #[Validate(['required', 'unique:offences,section'])]
    public string $section;

    public function submit()
    {
        $this->validate();
        $offence = Offence::query()->create([
            'name' => $this->name,
            'section' => $this->section,
        ]);
        $this->reset();
        $this->dispatch('offence_created', $offence->toArray());
        flash()->success('Offence created and added successfully');
    }

    public function render()
    {
        return view('livewire.app.offences.create');
    }
}
