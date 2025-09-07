<?php

namespace App\Livewire\App\Suspects;

use App\Concerns\AccessControl;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $suspect;

    public function mount(int $id)
    {
        $this->suspect = $this->getSuspectsQuery()
            ->with([
                'surety',
                'complaints',
                'offenceCategory',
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
