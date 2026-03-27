<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    use AccessControl;

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        if (Auth::user()->cannot('create return') && Auth::user()->cannot('view returns')) {
            abort(403);
        }
        $return = $this->getReturnsQuery()
            ->with([
                'type',
                'files',
                'quarter',
                'cases' => fn ($query) => $query->withPivot([
                    'section_type',
                ])->with(['parties', 'offences', 'status', 'category']),
                'courtCases' => fn ($query) => $query->withPivot([
                    'section_type',
                ])->with(['parties', 'offences', 'status', 'category']),
                'returnable',
            ])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.return', compact('return'))
            ->setPaper('a4');

        return $pdf->stream();
    }
}
