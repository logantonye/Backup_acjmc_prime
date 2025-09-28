<?php

namespace App\Livewire\Components;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LegalAdviceBadge extends Component
{
    public $count = 0;

    public function mount()
    {
        $this->count = Auth::user()->profile->legalAdvices()
            ->whereNull('sent_at')
            ->whereNull('status_id')
            ->notOld()->count();
        $this->count += Auth::user()->profile->dppLegalAdvices()
            ->whereNull('sent_at')
            ->whereNull('status_id')->count();
    }

    public function render()
    {
        return view('livewire.components.legal-advice-badge');
    }
}
