<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class InmateController extends Controller
{
    use AccessControl;

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        if (Auth::user()->cannot('view inmates')) {
            abort(403);
        }
        $inmate = $this->getInmatesQuery()
            ->with([
                'status',
                'category',
                'offences',
                'image',
                'court.profile',
            ])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.inmate', compact('inmate'))
            ->setPaper('a4');

        return $pdf->stream();
    }
}
