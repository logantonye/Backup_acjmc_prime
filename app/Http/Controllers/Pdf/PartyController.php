<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PartyController extends Controller
{
    use AccessControl;

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        if (Auth::user()->cannot('view parties')) {
            abort(403);
        }

        $party = $this->getPartiesQuery()
            ->with([
                'status',
                'offences',
                'image',
                'partyable',
            ])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.party', compact('party'))
            ->setPaper('a4');

        return $pdf->stream();
    }
}
