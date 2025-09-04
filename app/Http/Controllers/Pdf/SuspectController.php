<?php

namespace App\Http\Controllers\Pdf;

use App\Models\Suspect;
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
        $suspect = Suspect::with(['images', 'status', 'offenceCategory'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);
        $pdf = Pdf::loadView('pdf.suspect', compact('suspect'))
            ->setPaper('a4');
        return $pdf->stream();
    }
}
