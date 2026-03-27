<?php

namespace App\Livewire\App\Complaints;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $complaint;

    public function mount(int $id)
    {
        $this->authorize('view complaints');
        try {
            $this->complaint = $this->getComplaintsQuery()
                ->with([
                    'suspects' => ['images'],
                    'status',
                    'offences',
                    'victims' => ['image'],
                    'witnesses' => ['image'],
                    'files',
                    'creator',
                ])
                ->findOrFail($id);
        } catch (\Throwable $th) {
            if (Auth::user()->can('transfer complaints')) {
                $this->complaint = Auth::user()->profile->transferred()
                    ->with([
                        'suspects' => ['images'],
                        'status',
                        'offences',
                        'victims' => ['image'],
                        'witnesses' => ['image'],
                        'files',
                        'creator',
                    ])
                    ->findOrFail($id);

                return;
            }
            throw $th;
        }
    }

    public function render()
    {
        return view('livewire.app.complaints.detail');
    }
}
