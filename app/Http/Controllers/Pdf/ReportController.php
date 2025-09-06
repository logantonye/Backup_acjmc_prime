<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    use AccessControl;

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        if (Auth::user()->cannot('create report') && Auth::user()->cannot('view reports')) {
            abort(403);
        }
        $report = $this->getReportsQuery()
            ->with([
                'suspects',
                'type',
                'files',
                'reportable',
            ])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.report', compact('report'))
            ->setPaper('a4');

        return $pdf->stream();
    }
}
