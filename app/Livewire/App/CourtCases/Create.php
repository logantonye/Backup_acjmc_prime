<?php

namespace App\Livewire\App\CourtCases;

use App\Models\BailStatus;
use App\Models\CaseStatus;
use App\Models\CourtCaseCategory;
use App\Models\DetentionCenter;
use App\Models\Party;
use App\Models\Quarter;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Create extends Component
{
    public $judge_name;

    public $court_name;

    public $court_number;

    public $judicial_division;

    public $quarter;

    public $charge_number;

    public array $parties = [];

    public $alleged_offence;

    public $section_of_law;

    public $date_of_filling;

    public $date_assigned;

    public $date_of_arraignment;

    public $bail_status;

    public $place_of_detention;

    public $status;

    public $date_disposed;

    public $next_adjourn_date;

    public $category;

    public function mount()
    {
        $this->authorize('create court case');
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

    public function create()
    {
        $this->validate();
        $case = Auth::user()->profile->courtCases()->create([
            'detention_center_id' => $this->place_of_detention,
            'quarter_id' => $this->quarter,
            'bail_status_id' => $this->bail_status,
            'case_status_id' => $this->status,
            'court_case_category_id' => $this->category,
            'judge_name' => $this->judge_name,
            'judicial_division' => $this->judicial_division,
            'court_name' => $this->court_name,
            'court_number' => $this->court_number,
            'charge_number' => $this->charge_number,
            'offences' => $this->alleged_offence,
            'sections_of_law' => $this->section_of_law,
            'filled_at' => $this->date_of_filling,
            'assigned_at' => $this->date_assigned,
            'arraigned_at' => $this->date_of_arraignment,
            'next_adjourned_at' => $this->next_adjourn_date,
            'disposed_at' => $this->date_disposed,
        ]);

        if (isset($this->parties) && count($this->parties) > 0) {
            $case->parties()->attach(collect($this->parties)->pluck('id'));
        }
        sweetalert()->success('Case created successfully');
        $this->redirect(route('case.court.detail', ['id' => $case->id]), navigate: true);
    }

    #[Computed]
    public function bailStatuses()
    {
        return BailStatus::all(['id', 'name']);
    }

    #[Computed]
    public function detentionCenters()
    {
        return DetentionCenter::all(['id', 'name']);
    }

    #[Computed]
    public function statuses()
    {
        return CaseStatus::all(['id', 'name']);
    }

    #[Computed]
    public function quarters()
    {
        return Quarter::all(['id', 'name']);
    }

    #[Computed()]
    public function categories()
    {
        return CourtCaseCategory::all(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.app.court-cases.create');
    }

    protected function rules()
    {
        return [
            'judge_name' => ['required'],
            'court_name' => ['required'],
            'court_number' => ['required'],
            'judicial_division' => ['required'],
            'quarter' => ['required'],
            'charge_number' => ['required'],
            'category' => ['required'],
            'alleged_offence' => ['required'],
            'section_of_law' => ['required'],
            'date_of_filling' => ['required', 'date'],
            'date_assigned' => ['required', 'date'],
            'date_of_arraignment' => ['required', 'date'],
            'bail_status' => ['required'],
            'place_of_detention' => ['required'],
            'status' => ['required'],
            'date_disposed' => ['required', 'date'],
            'next_adjourn_date' => ['required', 'date'],
        ];
    }
}
