<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CaseFiles extends Component
{
    public $type;

    public function mount(string $type)
    {
        abort_if(($type != 'sent') && ($type != 'received') && ($type != 'forwarded'), 404);
        if ($type == 'sent') {
            $this->authorize('send case file');
        } elseif ($type == 'received') {
            $this->authorize('receive case file');
        } elseif ($type == 'forwarded') {
            $this->authorize('forward case file');
        } else {
            abort(403);
        }
        $this->type = $type;
    }

    #[Computed()]
    public function caseFiles()
    {
        return Auth::user()->profile->caseFiles()
            ->with(['parties'])
            ->paginate(5);
    }

    public function render()
    {
        return view('livewire.app.case-files');
    }
}
