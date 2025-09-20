<?php

namespace App\Livewire\App\DppCaseFiles;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    use AccessControl;

    public $ccr_number;

    public $complainant_name;

    public $ipo_name;

    public $suspects = [];

    public function mount()
    {
        $this->authorize('create dpp case file');
    }

    public function create()
    {
        $this->validate();
        $eligible = collect($this->getAccessControlModels('send dpp case file'))
            ->map(function ($model) {
                return User::query()->where('profileable_type', $model)->firstOrFail();
            })->firstOrFail();
        $file = Auth::user()->profile->dppCaseFiles()->create([
            'receivable_type' => $eligible->profileable_type,
            'receivable_id' => $eligible->profileable_id,
            'ccr_number' => $this->ccr_number,
            'complainant' => $this->complainant_name,
            'ipo' => $this->ipo_name,
        ]);
        $file->suspects()->attach(collect($this->suspects)->pluck('id'));
        $eligible->profile->notifications()->create([
            'message' => 'You have received a new dpp case file from ' . Auth::user()->profile->fullName(),
            'title' => 'Dpp Case file received',
            'link' => route('dpp-case-files.detail', ['id' => $file->id]),
        ]);
        $this->reset();
        sweetalert()->success("Case file successfully sent to {$eligible->profile->fullName()}");
        $this->redirect(route('dpp-case-files.detail', ['id' => $file->id]), navigate: true);
    }

    #[On('suspects-updated')]
    public function handleSuspectsUpdated($suspects)
    {
        // Update suspects array with the data from SuspectLinker
        $this->suspects = [];
        foreach ($suspects as $suspect) {
            $this->suspects[$suspect['id']] = $suspect;
        }
    }

    #[On('suspect-created-broadcast')]
    public function handleNewSuspectCreated($suspectData)
    {
        // Add newly created suspect automatically
        $this->suspects[$suspectData['id']] = $suspectData;
    }

    public function render()
    {
        return view('livewire.app.dpp-case-files.create');
    }

    // protected function rules()
    // {
    //     return [
    //         'sendable_id',
    //         'sendable_type',
    //         'receivable_type',
    //         'receivable_id',
    //         'ccr_number',
    //         'complainant',
    //         'ipo',
    //     ];
    // }
}
