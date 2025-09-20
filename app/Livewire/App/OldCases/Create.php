<?php

namespace App\Livewire\App\OldCases;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use App\Concerns\AccessControl;
use Livewire\Attributes\Computed;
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

    public $recipient;

    public function mount()
    {
        $this->authorize('create old case file');
    }

    public function create()
    {
        $this->validate();
        $eligible = collect($this->getAccessControlModels('send legal advice'))
            ->map(function ($model) {
                return User::query()->where('profileable_type', $model)->firstOrFail();
            })->firstOrFail();
        $recipient = User::query()->findOrFail($this->recipient);
        $caseFile = Auth::user()->profile->oldCases()->create([
            'forwardable_id' => $eligible->profileable_id,
            'forwardable_type' => $eligible->profileable_type,
            'receivable_id' => $recipient->profileable_id,
            'receivable_type' => $recipient->profileable_type,
            'remand_application_number' => $this->remand_application_number,
            'ccr_number' => $this->ccr_number,
            'offences' => $this->offences,
            'section_of_law' => $this->section_of_law,
            'magistrate_name' => $this->magistrate_name,
            'court_name' => $this->court_name,
            'court_number' => $this->court_number,
            'magisterial_district' => $this->magisterial_district,
            'old' => true,
        ]);
        $caseFile->parties()->attach(collect($this->parties)->pluck('id'));
        $this->reset();
        sweetalert()->success("Case file successfully sent to {$eligible->profile->fullName()}");
        $this->redirect(route('legal-advices.detail', ['id' => $caseFile->id]), navigate: true);
    }

    #[On('party-created-broadcast')]
    public function addParty($party)
    {
        // Avoid duplicates
        if (! isset($this->parties[$party['id']])) {
            $this->parties[$party['id']] = $party;
            $this->dispatch('parties-updated', $this->parties);
        }
    }

    #[On('parties-updated')]
    public function handlePartiesUpdated($parties)
    {
        // Update parties array with the data from party Linker
        $this->parties = [];
        foreach ($parties as $party) {
            $this->parties[$party['id']] = $party;
        }
    }

    #[Computed()]
    public function eligible()
    {
        return User::query()
            ->whereIn('profileable_type', $this->getAccessControlModels('create old case file'))
            ->get()->map(function ($user) {
                $user->description = split_by_capitals(Str::of($user->profileable_type)->explode('\\')->last());
                $user->name = $user->profile->fullName();
                return $user;
            });
    }

    public function render()
    {
        return view('livewire.app.old-cases.create');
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
            'recipient' => ['required']
        ];
    }
}
