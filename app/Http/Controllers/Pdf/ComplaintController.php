<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    use AccessControl;

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        if (Auth::user()->cannot('view complaints')) {
            abort(403);
        }
        $complaint = $this->getComplaintsQuery()
            ->with([
                'suspects' => ['images'],
                'status',
                'offences',
                'officers',
                'victims' => ['image'],
                'witnesses' => ['image'],
                'files',
                'creator',
            ])
            ->findOrFail($id);
        $pdf = Pdf::loadView('pdf.complaint', compact('complaint'));

        return $pdf->stream();
    }
}
