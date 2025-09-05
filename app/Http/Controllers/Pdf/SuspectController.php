<?php

namespace App\Http\Controllers\Pdf;

use App\Models\Suspect;
use App\Models\Profiles\Commissioner;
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
        if (Auth::user()->profileable_type === Commissioner::class) {
            // Commissioners can view any suspect
            $suspect = Suspect::with(['images', 'status', 'offenceCategory'])
                ->findOrFail($id);
        } else {
            // Police officers can only view their own suspects
            $suspect = Auth::user()->profile->suspects()->with(['images', 'status', 'offenceCategory'])
                ->findOrFail($id);
        }

        $pdf = Pdf::loadView('pdf.suspect', compact('suspect'))
            ->setPaper('a4');
        return $pdf->stream();
    }
}
