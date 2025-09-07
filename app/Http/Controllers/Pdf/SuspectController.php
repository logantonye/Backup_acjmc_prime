<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class SuspectController extends Controller
{
    use AccessControl;

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        if (Auth::user()->cannot('view suspects')) {
            abort(403);
        }
        $suspect = $this->getSuspectsQuery()
            ->with([
                'surety',
                'complaints',
                'offenceCategory',
            ])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.suspect', compact('suspect'))
            ->setPaper('a4');

        return $pdf->stream();
    }
}
