<?php

namespace App\Livewire\App;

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
        } else {
            $this->authorize('forward case file');
        }
        $this->type = $type;
    }

    public function render()
    {
        return view('livewire.app.case-files');
    }
}
