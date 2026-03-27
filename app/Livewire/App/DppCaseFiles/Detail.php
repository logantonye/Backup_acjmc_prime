<?php

namespace App\Livewire\App\DppCaseFiles;

use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $file;

    public function mount(int $id)
    {
        abort_if(Auth::user()->cannot('send dpp case file')
            && Auth::user()->cannot('receive dpp case file')
            && Auth::user()->cannot('view dpp case file'), 403);

        $this->file = (Auth::user()->can('view dpp case file'))
            ? $this->getDppCaseFilesQuery()
                ->with(['suspects', 'sendable', 'receivable'])
                ->findOrFail($id)
            : Auth::user()->profile->dppCaseFiles()
                ->with(['suspects', 'sendable', 'receivable'])
                ->findOrFail($id);
    }

    public function acknowledge()
    {
        abort_unless(Auth::user()->can('receive dpp case file'), 403);
        $this->file->update([
            'receivable_acknowledged' => true,
            'received_at' => now(),
        ]);
        $advice = Auth::user()->profile->dppLegalAdvices()->create([
            'receivable_id' => $this->file->sendable->id,
            'receivable_type' => $this->file->sendable::class,
            'ccr_number' => $this->file->ccr_number,
            'complainant' => $this->file->complainant,
            'ipo' => $this->file->ipo,
        ]);
        $advice->suspects()->attach($this->file->suspects->pluck('id'));
        $this->file->sendable->notifications()->create([
            'message' => "{$this->file->receivable->fullName()} has acknowledged receiving the DPP case file you sent to them",
            'title' => 'DPP Case file acknowledged',
            'link' => route('dpp-case-files.detail', ['id' => $this->file->id]),
        ]);
        flash()->success('DPP Case file acknowledged successfully');
    }

    public function render()
    {
        return view('livewire.app.dpp-case-files.detail');
    }
}
