<?php

namespace App\Livewire\App\CaseFiles;

use App\Concerns\AccessControl;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $file;

    public $receiver = null;

    public function mount(int $id)
    {
<<<<<<< HEAD
        // Check if user has any case file permissions OR view divisions permission
        $hasCaseFilePermission = Auth::user()->can('send case file')
            || Auth::user()->can('forward case file')
            || Auth::user()->can('receive case file')
            || Auth::user()->can('view case file');

        if (! $hasCaseFilePermission) {
            // Check if user has view divisions permission as fallback
            $this->authorize('view divisions');
        }

        // Get the case file - use appropriate query based on permissions
        if ($hasCaseFilePermission) {
            $this->file = $this->getCaseFilesQuery()
                ->with(['parties', 'forwardable', 'receivable', 'fileable'])
                ->findOrFail($id);
        } else {
            // User has view divisions permission, get allowed types and find the file
            $allowedTypes = $this->getAccessControlModels('view divisions');
            abort_if(empty($allowedTypes), 403, 'You do not have access to view this case file.');

            $this->file = \App\Models\CaseFile::query()
                ->whereIn('fileable_type', $allowedTypes)
                ->with(['parties', 'forwardable', 'receivable', 'fileable'])
                ->findOrFail($id);
        }

=======
        abort_if(Auth::user()->cannot('send case file')
            && Auth::user()->cannot('forward case file')
            && Auth::user()->cannot('receive case file')
            && Auth::user()->cannot('view case file'), 403);
        $this->file = $this->getCaseFilesQuery()
            ->with(['parties', 'forwardable', 'receivable', 'fileable'])
            ->findOrFail($id);
>>>>>>> main
        if (Auth::user()->can('forward case file')) {
            $this->receiver = collect($this->getAccessControlModels('forward case file'))
                ->map(function ($model) {
                    return User::query()->where('profileable_type', $model)->firstOrFail();
                })->firstOrFail();
        }
    }

    public function acknowledge()
    {
        if (Auth::user()->can('forward case file')) {
            $this->file->update([
                'forwardable_acknowledged' => true,
                'forwardable_acknowledged_at' => now(),
            ]);
            $this->file->fileable->notifications()->create([
                'message' => "{$this->file->forwardable->fullName()} has acknowledge receiving the case file you sent to them",
                'title' => 'Case file acknowledged',
                'link' => route('case-files-detail', ['id' => $this->file->id]),
            ]);
            flash()->success('Case file acknowledged successfully');

            return;
        }
        if (Auth::user()->can('receive case file')) {
            $this->file->update([
                'receivable_acknowledged' => true,
                'received_at' => now(),
            ]);
            $this->file->forwardable->notifications()->create([
                'message' => "{$this->file->receivable->fullName()} has acknowledge receiving the case file you forwarded to them",
                'title' => 'Case file acknowledged',
                'link' => route('case-files-detail', ['id' => $this->file->id]),
            ]);
            $legalAdvice = Auth::user()->profile->legalAdvices()->create([
<<<<<<< HEAD
                'category' => $this->file->category,
=======
             'category' => $this->category,
>>>>>>> main
                'forwardable_id' => $this->file->forwardable->id,
                'forwardable_type' => $this->file->forwardable::class,
                'receivable_id' => $this->file->fileable->id,
                'receivable_type' => $this->file->fileable::class,
                'remand_application_number' => $this->file->remand_application_number,
                'ccr_number' => $this->file->ccr_number,
                'offences' => $this->file->offences,
                'section_of_law' => $this->file->section_of_law,
                'magistrate_name' => $this->file->magistrate_name,
                'court_name' => $this->file->court_name,
                'court_number' => $this->file->court_number,
                'magisterial_district' => $this->file->magisterial_district,
            ]);
            $legalAdvice->parties()->attach($this->file->parties->pluck('id'));
            flash()->success('Case file acknowledged successfully');

            return;
        }
        abort(403);
    }

    public function forward()
    {
        abort_unless(Auth::user()->can('forward case file'), 403);
        $this->file->update([
            'receivable_id' => $this->receiver->profileable_id,
            'receivable_type' => $this->receiver->profileable_type,
            'forwarded_at' => now(),
        ]);
        $this->file->fileable->notifications()->create([
            'message' => "{$this->file->forwardable->fullName()} have forwarded the case file you sent to the {$this->file->receivable->fullName()}",
            'title' => 'Case file acknowledge',
            'link' => route('case-files-detail', ['id' => $this->file->id]),
        ]);
        $this->file->receivable->notifications()->create([
            'message' => "{$this->file->forwardable->fullName()} have forwarded a case file to you from {$this->file->fileable->fullName()}",
            'title' => 'Case file Received',
            'link' => route('case-files-detail', ['id' => $this->file->id]),
        ]);
        flash()->success('Case file forwarded successfully');
    }

    public function render()
    {
        return view('livewire.app.case-files.detail');
    }
}
