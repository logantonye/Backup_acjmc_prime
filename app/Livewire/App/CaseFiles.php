<?php

namespace App\Livewire\App;

use Livewire\Component;

class CaseFiles extends Component
{
    public $type;

    public function mount(string $type)
    {
        abort_if(($type != 'sent') && ($type != 'received'), 403);
        if ($type == 'sent') {
            $this->authorize('send case files');
        } elseif ($type == 'received') {
            $this->authorize('receive case files');
        }
        $this->type = $type;
    }

    public function render()
    {
        return view('livewire.app.case-files');
    }
}
