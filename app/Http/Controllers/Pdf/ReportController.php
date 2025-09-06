<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    use AccessControl;

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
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
