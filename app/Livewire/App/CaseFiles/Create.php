<?php

namespace App\Livewire\App\CaseFiles;

use App\Models\User;
use App\Models\Party;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Concerns\AccessControl;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    use AccessControl;

    public $remand_application_number;

    public $ccr_number;

    public $parties = [];

    public $offences;

    public $section_of_law;

    public $magistrate_name;

    public $court_name;

    public $court_number;

    public $magisterial_district;

    public $date_sent;

    public function mount()
    {
        $this->authorize('send case file');
    }

    public function create()
    {
        $this->validate();
        $eligible = collect($this->getAccessControlModels('send case file'))
            ->map(function ($model) {
                return User::query()->where('profileable_type', $model)->firstOrFail();
            })->firstOrFail();
        $caseFile = Auth::user()->profile->caseFiles()->create([
            'forwardable_id' => $eligible->profileable_id,
            'forwardable_type' => $eligible->profileable_type,
            'remand_application_number' => $this->remand_application_number,
            'ccr_number' => $this->ccr_number,
            'offences' => $this->offences,
            'section_of_law' => $this->section_of_law,
            'magistrate_name' => $this->magistrate_name,
            'court_name' => $this->court_name,
            'court_number' => $this->court_number,
            'magisterial_district' => $this->magisterial_district,
            'sent_at' => $this->date_sent,
        ]);
        $caseFile->parties()->attach(collect($this->parties)->pluck('id'));
        $eligible->profile->notifications()->create([
            'message' => 'You have received a new case file from ' . Auth::user()->profile->fullName(),
            'title' => 'Case file received',
            'link' => route('case-files-detail', ['id' => $caseFile->id])
        ]);
        $this->reset();
        sweetalert()->success("Case file successfully sent to {$eligible->profile->fullName()}");
        $this->redirect(route('case-files-detail', ['id' => $caseFile->id]), navigate: true);
    }

    #[On('parties-selected')]
    public function handleSelectedParties($parties)
    {
        Party::query()
            ->findMany($parties)
            ->each(function ($party) {
                $this->parties[$party->id] = $party->toArray();
            });
        $this->dispatch('parties-updated', $this->parties);
    }

    #[On('new_party_added')]
    public function addParty($party)
    {
        $this->parties[$party['id']] = $party;
        $this->dispatch('parties-updated', $this->parties);
    }

    #[On('party-removed')]
    public function handlePartyRemoved($key)
    {
        $this->parties = collect($this->parties)->forget($key)->toArray();
        $this->dispatch('parties-updated', $this->parties);
    }

    public function render()
    {
        return view('livewire.app.case-files.create');
    }

    protected function rules()
    {
        return [
            'remand_application_number' => 'required',
            'ccr_number' => 'required',
            'parties' => 'required|array|min:1',
            'offences' => 'required',
            'section_of_law' => 'required',
            'magistrate_name' => 'required',
            'court_name' => 'required',
            'court_number' => 'required',
            'magisterial_district' => 'required',
            'date_sent' => 'required',
        ];
    }
}
