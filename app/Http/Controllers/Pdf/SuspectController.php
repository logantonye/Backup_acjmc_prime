<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class SuspectController extends Controller
{
    use AccessControl;
    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        $suspect = $this->getSuspectsQuery()
            ->with([
                'surety',
                'complaints',
                'offenceCategory'
            ])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.suspect', compact('suspect'))
            ->setPaper('a4');
        return $pdf->stream();
    }
}
