<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class NonCustodialConvictController extends Controller
{
    use AccessControl;

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        if (Auth::user()->cannot('view non custodial convicts')) {
            abort(403);
        }
        $convict = $this->getNonCustodialConvictsQuery()
            ->with([
                'status',
                'category',
                'offences',
                'image',
                'court.profile',
            ])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.non-custodial-convict', compact('convict'))
            ->setPaper('a4');

        return $pdf->stream();
    }
}
