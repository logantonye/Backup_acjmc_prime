<?php

namespace App\Livewire\App\Suspects;

use App\Traits\CommissionerAccess;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;

class Detail extends Component
{
    use CommissionerAccess;

    public $suspect;

    public function mount(int $id)
    {
        $this->suspect = $this->getSuspectsQuery()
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
