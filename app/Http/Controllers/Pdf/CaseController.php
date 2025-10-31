<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CaseController extends Controller
{
    use AccessControl;

    public function __invoke(int $id): Response
    {
        $case = $this->getCasesQuery()->with([
            'status',
            'bailStatus',
            'category',
            'quarter',
            'chargeNumbers',
            'offences',
            'detentionCenter',
            'caseable',
            'parties.image',
        ])->find($id);

        if (! $case) {
            throw new NotFoundHttpException('Case not found');
        }

        $pdf = Pdf::loadView('pdf.case', [
            'case' => $case,
        ])->setPaper('a4');

        return $pdf->stream('case-' . $case->id . '.pdf');
    }
}
