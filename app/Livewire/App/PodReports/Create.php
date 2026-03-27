<?php

namespace App\Livewire\App\PodReports;

use App\Concerns\AccessControl;
use App\Concerns\ValidatesDateInputs;
use App\Concerns\WithTempUploadedFiles;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    use AccessControl;
    use ValidatesDateInputs;
    use WithTempUploadedFiles;

    // Step 1 - Basic Report Information
    public $report_title;

    public $date_of_visit;

    public $facility_name;

    public $report_start_date;

    public $report_end_date;

    public $detention_place;

    public $number_of_arrests;

    public $number_of_bail_granted;

    public $number_of_cases_charged;

    public $number_of_transferred_cases;

    public $number_of_suspects_in_detention;

    // Step 1 - Orders/Directives (COMMENTED OUT - may be requested back)
    // public $number_of_directives_affected;

    // public $order_of_remand;

    // public $directive_improved_healthcare;

    // public $directive_release_unknown_offences;

    // public $directive_release_minors;

    // public $order_of_arraignment;

    // public $order_granting_bail;

    // public $order_releasing_illegally_detained;

    // public $directive_separation_minors;

    // public $general_comments;

    // Step 2 - Police Inspection
    public $action_taken_by_magistrate;

    public $magistrate_name;

    public $officer_in_charge_name;

    public $remark;

    #[Validate(['required'])]
    public $files;

    #[Validate(['required'])]
    public $recipient;

    protected array $dateInputFields = [
        'date_of_visit',
        'report_start_date',
        'report_end_date',
    ];

    public function mount()
    {
        $this->authorize('create pod report');
    }

    #[Computed()]
    public function recipients()
    {
        $query = User::query();
        foreach ($this->getAccessControlModels('create pod report') as $item) {
            $query->orWhere('profileable_type', $item);
        }

        return $query->get()->map(fn ($user) => [
            'id' => $user->id,
            'name' => $user->profile->fullName(),
        ])->toArray();
    }

    public function create()
    {
        $this->validate();
        $report = Auth::user()->profile->podReports()->create([
            'recipient_id' => $this->recipient,
            'title' => $this->report_title,
            'start_at' => $this->report_start_date,
            'end_at' => $this->report_end_date,
            'pod' => $this->detention_place,
            'arrest_count' => $this->number_of_arrests,
            'bail_count' => $this->number_of_bail_granted,
            'to_court_count' => $this->number_of_cases_charged,
            'transferred_count' => $this->number_of_transferred_cases,
            'in_detention_count' => $this->number_of_suspects_in_detention,
            'facility_name' => $this->facility_name,
            // Directives fields commented out - may be requested back
            // 'directive_affected' => $this->number_of_directives_affected,
            // 'remand_in_correctional' => $this->order_of_remand,
            // 'directives_health_care' => $this->directive_improved_healthcare,
            // 'unknown_to_law' => $this->directive_release_unknown_offences,
            // 'directive_minors' => $this->directive_release_minors,
            // 'order_arraignment' => $this->order_of_arraignment,
            // 'order_bail' => $this->order_granting_bail,
            // 'order_illegal' => $this->order_releasing_illegally_detained,
            // 'directive_separation' => $this->directive_separation_minors,
            // 'comments' => $this->general_comments,
            'remark' => $this->remark,
            'magistrate_name' => $this->magistrate_name,
            'magistrate_action' => $this->action_taken_by_magistrate,
            'officer_name' => $this->officer_in_charge_name,
        ]);
        if ($this->files) {
            $report->files()->createMany(collect($this->files)->map(fn ($file) => [
                'path' => $this->temporaryUploadedFile($file, true),
            ])->toArray());
        }
        $recipient = User::find($this->recipient);
        if ($recipient) {
            $recipient->profile->notifications()->create([
                'title' => 'New Report Received',
                'message' => 'You have received a new report from '.Auth::user()->profile->fullName(),
                'link' => route('pod-reports.detail', $report->id),
            ]);
        }
        sweetalert()->success('Report created successfully');
        $this->reset();
        $this->dispatch('pod-report-created');
        $this->redirect(route('pod-reports.detail', ['id' => $report->id]), navigate: true);
    }

    protected function rules()
    {
        return [
            // Step 1 - Basic Report Information
            'report_title' => ['required', 'string', 'max:255'],
            'date_of_visit' => ['required', 'date'],
            'facility_name' => ['required', 'string', 'max:255'],
            'report_start_date' => ['required', 'date'],
            'report_end_date' => ['required', 'date', 'after_or_equal:report_start_date'],
            'detention_place' => ['nullable', 'string', 'max:255'],
            'number_of_arrests' => ['required', 'integer', 'min:0'],
            'number_of_bail_granted' => ['required', 'integer', 'min:0'],
            'number_of_cases_charged' => ['required', 'integer', 'min:0'],
            'number_of_transferred_cases' => ['required', 'integer', 'min:0'],
            'number_of_suspects_in_detention' => ['required', 'integer', 'min:0'],

            // Step 1 - Orders/Directives (COMMENTED OUT - may be requested back)
            // 'number_of_directives_affected' => ['required', 'integer', 'min:0'],
            // 'order_of_remand' => ['required', 'integer', 'min:0'],
            // 'directive_improved_healthcare' => ['required', 'integer', 'min:0'],
            // 'directive_release_unknown_offences' => ['required', 'integer', 'min:0'],
            // 'directive_release_minors' => ['required', 'integer', 'min:0'],
            // 'order_of_arraignment' => ['required', 'integer', 'min:0'],
            // 'order_granting_bail' => ['required', 'integer', 'min:0'],
            // 'order_releasing_illegally_detained' => ['required', 'integer', 'min:0'],
            // 'directive_separation_minors' => ['required', 'integer', 'min:0'],
            // 'general_comments' => ['nullable', 'string'],

            // Step 2 - Police Inspection
            'action_taken_by_magistrate' => ['required', 'string'],
            'magistrate_name' => ['required', 'string', 'max:255'],
            'officer_in_charge_name' => ['required', 'string', 'max:255'],
            'remark' => ['nullable', 'string'],
        ];
    }

    public function render()
    {
        return view('livewire.app.pod-reports.create');
    }
}
