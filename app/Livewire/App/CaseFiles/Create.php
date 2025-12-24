<?php

namespace App\Livewire\App\CaseFiles;

use App\Concerns\AccessControl;
use App\Concerns\ManagesParties;
use App\Enums\CaseFileCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Create extends Component
{
    use AccessControl;
    use ManagesParties;

    public ?int $category = null;

    public $remand_application_number;

    public $ccr_number;

    public $offences;

    public $section_of_law;

    public $magistrate_name;

    public $court_name;

    public $court_number;

    public $magisterial_district;

    public $date_sent;

    #[Computed]
    public function categories(): array
    {
        return CaseFileCategory::cases();
    }

    public function mount()
    {
        $this->authorize('send case file');
        $this->initializePartyManagement();
    }

    public function create()
    {
        $this->validate();
        $eligible = collect($this->getAccessControlModels('send case file'))
            ->map(function ($model) {
                return User::query()
                    ->where('profileable_type', $model)
                    ->firstOrFail();
            })
            ->firstOrFail();
        $caseFile = Auth::user()
            ->profile->caseFiles()
            ->create([
                'category' => $this->category,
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
        $caseFile
            ->parties()
            ->attach(
                collect($this->parties)
                    ->pluck('id')
                    ->filter()
                    ->unique()
                    ->values(),
            );
        $eligible->profile->notifications()->create([
            'message' => 'You have received a new dpp case file from '.
                Auth::user()->profile->fullName(),
            'title' => 'Dpp Case file received',
            'link' => route('case-files-detail', ['id' => $caseFile->id]),
        ]);
        $this->reset();
        $this->initializePartyManagement();
        sweetalert()->success(
            "Case file successfully sent to {$eligible->profile->fullName()}",
        );
        $this->redirect(
            route('case-files-detail', ['id' => $caseFile->id]),
            navigate: true,
        );
    }

    #[On('party-created-broadcast')]
    public function addParty($party)
    {
        $this->appendPartyFromBroadcast($party);
    }

    #[On('parties-updated')]
    public function handlePartiesUpdated($parties)
    {
        $this->syncPartiesFromLinker($parties);
    }

    public function render()
    {
        return view('livewire.app.case-files.create');
    }

    protected function rules()
    {
        $categoryValues = implode(
            ',',
            array_column(CaseFileCategory::cases(), 'value'),
        );

        return [
            'category' => "required|integer|in:{$categoryValues}",
            'remand_application_number' => 'required',
            'ccr_number' => 'nullable',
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
