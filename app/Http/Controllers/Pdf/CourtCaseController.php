<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CourtCaseController extends Controller
{
    use AccessControl;

    public function __invoke(int $id): Response
    {
        $courtCase = $this->getCourtCasesQuery()->with([
            'status',
            'bailStatus',
            'category',
            'quarter',
            'offences',
            'detentionCenter',
            'caseable',
            'parties.image',
        ])->find($id);

        if (! $courtCase) {
            throw new NotFoundHttpException('Court case not found');
        }

        $pdf = Pdf::loadView('pdf.court-case', [
            'case' => $courtCase,
        ])->setPaper('a4');

        return $pdf->stream('court-case-'.$courtCase->id.'.pdf');
    }
}
