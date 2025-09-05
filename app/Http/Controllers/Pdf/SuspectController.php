<?php

namespace App\Http\Controllers\Pdf;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SuspectController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        $suspect = Auth::user()->profile->suspects()->with(['images', 'status', 'offenceCategory'])
            ->findOrFail($id);
        $pdf = Pdf::loadView('pdf.suspect', compact('suspect'))
            ->setPaper('a4');
        return $pdf->stream();
    }
}
