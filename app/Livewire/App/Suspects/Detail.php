<?php

namespace App\Livewire\App\Suspects;

use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class Detail extends Component
{
    public $suspect;

    public function mount(int $id)
    {
        $this->suspect = Auth::user()->profile->suspects()
            ->with([
                'surety',
                'complaints',
                'offenceCategory'
            ])
            ->findOrFail($id);
    }

    public function print()
    {
        $suspect = $this->suspect;
        $pdf = Pdf::loadView('pdf.suspect', compact('suspect'))
            ->setPaper('a4');
        return $pdf->download("suspect-{$suspect->id}.pdf");
    }

    public function render()
    {
        return view('livewire.app.suspects.detail');
    }
}
