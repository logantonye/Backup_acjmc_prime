<?php

namespace App\Http\Controllers\Pdf;

use App\Concerns\AccessControl;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ConvictController extends Controller
{
    use AccessControl;

    /**
     * Handle the incoming request.
     */
    public function __invoke(int $id)
    {
        if (Auth::user()->cannot('view convicts')) {
            abort(403);
        }
        
        $convict = $this->getConvictsQuery()
            ->with([
                'status',
                'category',
                'offences',
                'image',
                'convictable',
            ])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.convict', compact('convict'))
            ->setPaper('a4');

        return $pdf->stream();
    }
}