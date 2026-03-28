<?php

namespace App\Livewire\App\Reports;

use App\Concerns\AccessControl;
use App\Concerns\ValidatesDateInputs;
use App\Concerns\WithTempUploadedFiles;
use App\Models\ReportType;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class Create extends Component
{
    use AccessControl;
    use ValidatesDateInputs;
    use WithFileUploads;
    use WithTempUploadedFiles;

    public $suspects = [];

    public $convicts = [];

    public $inmates = [];

    public $non_custodial_convicts = [];

    public $title = '';

    public $summary = '';

    public $type;

    public $files;

    public $start_date = null;

    public $end_date = null;

    public $recipient = null;

    public $officer;

    protected array $dateInputFields = [
        'start_date',
        'end_date',
    ];

    public function mount()
    {
        $this->authorize('create report');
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

    #[On('convicts-updated')]
    public function handleConvictsUpdated($convicts)
    {
        $this->convicts = [];
        foreach ($convicts as $convict) {
            $this->convicts[$convict['id']] = $convict;
        }
    }

    #[On('non-custodial-convicts-updated')]
    public function handleNonCustodialConvictsUpdated($non_custodial_convicts)
    {
        $this->non_custodial_convicts = [];
        foreach ($non_custodial_convicts as $convict) {
            $this->non_custodial_convicts[$convict['id']] = $convict;
        }
    }

    #[On('convict-created-broadcast')]
    public function handleNewConvictCreated($convictData)
    {
        $this->convicts[$convictData['id']] = $convictData;
    }

    #[On('inmates-updated')]
    public function handleInmatesUpdated($inmates)
    {
        $this->inmates = [];
        foreach ($inmates as $inmate) {
            $this->inmates[$inmate['id']] = $inmate;
        }
    }

    #[On('inmate-created-broadcast')]
    public function handleInmateCreated($inmateData)
    {
        $this->inmates[$inmateData['id']] = $inmateData;
    }

    #[Computed()]
    public function types()
    {
        return ReportType::all();
    }

    #[Computed()]
    public function recipients()
    {
        $query = User::query();
        foreach ($this->getAccessControlModels('create report') as $item) {
            $query->orWhere('profileable_type', $item);
        }

<<<<<<< HEAD
        return $query->get()->map(fn ($user) => [
=======
        return $query->get()->map(fn($user) => [
>>>>>>> main
            'id' => $user->id,
            'name' => $user->profile->fullName(),
        ])->toArray();
    }

    public function submit()
    {
        $this->validate();
        $report = Auth::user()->profile->reports()->create([
            'title' => $this->title,
            'description' => $this->summary,
            'report_type_id' => $this->type,
            'started_at' => $this->start_date,
            'ended_at' => $this->end_date,
            'recipient_id' => $this->recipient,
            'status' => 'not_opened',
            'officer' => $this->officer,
        ]);
        $report->suspects()->attach(collect($this->suspects)->pluck('id'));
        $report->convicts()->attach(collect($this->convicts)->pluck('id'));
        $report->inmates()->attach(collect($this->inmates)->pluck('id'));
        $report->nonCustodialConvicts()->attach(collect($this->non_custodial_convicts)->pluck('id'));
        if ($this->files) {
<<<<<<< HEAD
            $report->files()->createMany(collect($this->files)->map(fn ($file) => [
=======
            $report->files()->createMany(collect($this->files)->map(fn($file) => [
>>>>>>> main
                'path' => $this->temporaryUploadedFile($file, true),
            ])->toArray());
        }
        $recipient = User::find($this->recipient);
        if ($recipient) {
            $recipient->profile->notifications()->create([
                'title' => 'New Report Received',
<<<<<<< HEAD
                'message' => 'You have received a new report from '.Auth::user()->profile->fullName(),
=======
                'message' => 'You have received a new report from ' . Auth::user()->profile->fullName(),
>>>>>>> main
                'link' => route('reports.detail', ['id' => $report->id]),
            ]);
        }
        $this->reset();
        $this->dispatch('report-created');
        $this->redirect(route('reports.detail', ['id' => $report->id]), navigate: true);
        sweetalert()->success('The report has been created successfully and is being processed.');
    }

    public function render()
    {
        return view('livewire.app.reports.create');
    }

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'summary' => 'required|string',
            'type' => 'required|exists:report_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'files' => 'nullable|array',
            'recipient' => 'required|exists:users,id',
            // 'files.*' => [File::types(['image/jpeg', 'image/png', 'image/jpg']), 'max:1024'], // 1MB Max
        ];
    }
}
