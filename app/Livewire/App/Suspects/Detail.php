<?php

namespace App\Livewire\App\Suspects;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $suspect;

    public function mount(int $id)
    {
        $this->authorize('view suspects');
        try {
            $this->suspect = $this->getSuspectsQuery()
                ->with([
                    'surety',
                    'complaints',
                    'offenceCategory',
                ])
                ->findOrFail($id);
        } catch (\Throwable $th) {
            if (Auth::user()->can('transfer complaints')) {
                $this->suspect = Auth::user()->profile->transferredSuspect()
                    ->with([
                        'surety',
                        'complaints',
                        'offenceCategory',
                    ])
                    ->findOrFail($id);

                return;
            }
            throw $th;
        }
    }

    public function render()
    {
        return view('livewire.app.suspects.detail');
    }
}
