<?php

namespace App\Livewire\App\CaseFiles;

use App\Models\User;
use Livewire\Component;
use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;

class Detail extends Component
{
    use AccessControl;

    public $file;

    public $fileId;

    public $receiver = null;

    public function mount(int $id)
    {
        abort_if(Auth::user()->cannot('send case file')
            && Auth::user()->cannot('forward case file')
            && Auth::user()->cannot('receive case file'), 403);
        $this->fileId = $id;
        $this->loadFile();
    }

    public function acknowledge()
    {
        if (Auth::user()->can('forward case file')) {
            $update = [
                'forwardable_acknowledged' => true
            ];
            $this->file->fileable->notifications()->create([
                'message' => "{$this->file->forwardable->fullName()} have acknowledge receiving the case file you sent to them",
                'title' => 'Case file acknowledged',
                'link' => route('case-files-detail', ['id' => $this->file->id])
            ]);
        } elseif (Auth::user()->can('receive case file')) {
            $update = [
                'receivable_acknowledged' => true
            ];
            $this->file->forwardable->notifications()->create([
                'message' => "{$this->file->receivable->fullName()} have acknowledge receiving the case file you forwarded to them",
                'title' => 'Case file acknowledged',
                'link' => route('case-files-detail', ['id' => $this->file->id])
            ]);
        } else {
            abort(403);
        }
        $this->file->update($update);
        flash()->success('Case file acknowledged successfully');
    }

    public function forward()
    {
        abort_unless(Auth::user()->can('forward case file'), 403);
        $this->file->update([
            'receivable_id' => $this->receiver->profileable_id,
            'receivable_type' => $this->receiver->profileable_type,
            'forwarded_at' => now()
        ]);
        $this->file->fileable->notifications()->create([
            'message' => "{$this->file->forwardable->fullName()} have forwarded the case file you sent to the {$this->file->receivable->fullName()}",
            'title' => 'Case file acknowledge',
            'link' => route('case-files-detail', ['id' => $this->file->id])
        ]);
        $this->file->receivable->notifications()->create([
            'message' => "{$this->file->forwardable->fullName()} have forwarded a case file to you from {$this->file->fileable->fullName()}",
            'title' => 'Case file Received',
            'link' => route('case-files-detail', ['id' => $this->file->id])
        ]);
        flash()->success('Case file forwarded successfully');
    }

    private function loadFile()
    {
        $this->file = Auth::user()->profile->caseFiles()
            ->with(['parties', 'forwardable', 'receivable', 'fileable'])
            ->findOrFail($this->fileId);
        if (Auth::user()->can('forward case file')) {
            $this->receiver = collect($this->getAccessControlModels('forward case file'))
                ->map(function ($model) {
                    return User::query()->where('profileable_type', $model)->firstOrFail();
                })->firstOrFail();
        }
    }

    public function render()
    {
        return view('livewire.app.case-files.detail');
    }
}
