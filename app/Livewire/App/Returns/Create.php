<?php

namespace App\Livewire\App\Returns;

use App\Concerns\AccessControl;
use App\Concerns\ValidatesDateInputs;
use App\Concerns\WithTempUploadedFiles;
use App\Models\Quarter;
use App\Models\ReturnType;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use AccessControl;
    use ValidatesDateInputs;
    use WithFileUploads;
    use WithTempUploadedFiles;

    public $title;

    public $type;

    // For linking cases - Part B (Assigned) by category
    public $assigned_criminal_charges = [];

    public $assigned_remand_applications = [];

    public $assigned_continued_detention = [];

    public $assigned_private_complaints = [];

    public $assigned_old_dpp_cases = [];

    // For linking cases - Part C (Disposed) by category
    public $disposed_criminal_charges = [];

    public $disposed_remand_applications = [];

    public $disposed_continued_detention = [];

    public $disposed_private_complaints = [];

    public $disposed_old_dpp_cases = [];

    // High Court - Part B (Assigned) by category
    public $assigned_criminal_cases_hc = [];

    public $assigned_bail_applications_hc = [];

    public $assigned_criminal_appeals_hc = [];

    // High Court - Part C (Disposed) by category
    public $disposed_criminal_cases_hc = [];

    public $disposed_bail_applications_hc = [];

    public $disposed_criminal_appeals_hc = [];

    public $files;

    public $start_date = null;

    public $end_date = null;

    public $recipient;

    public $role = null;

    public $quarter;

    // Magistrate Court - Part A (Brought Forward)
    public $bf_criminal_charges = 0;

    public $bf_remand_applications = 0;

    public $bf_continued_detention = 0;

    public $bf_private_complaints = 0;

    public $bf_old_dpp_cases = 0;

    // Magistrate Court - Part D (Pending)
    public $pending_criminal_charges = 0;

    public $pending_remand_applications = 0;

    public $pending_continued_detention = 0;

    public $pending_private_complaints = 0;

    public $pending_old_dpp_cases = 0;

    // High Court - Part A (Brought Forward)
    public $bf_criminal_cases_hc = 0;

    public $bf_bail_applications = 0;

    public $bf_criminal_appeals = 0;

    // High Court - Part D (Pending)
    public $pending_criminal_cases_hc = 0;

    public $pending_bail_applications = 0;

    public $pending_criminal_appeals = 0;

    // Common fields
    public $court_name;

    public $magistrate_name;

    public $judge_name;

    public $judicial_division;

    protected array $dateInputFields = ['start_date', 'end_date'];

    public function mount()
    {
        $this->authorize('create return');
        $this->assigned_criminal_charges = [];
        $this->assigned_remand_applications = [];
        $this->assigned_continued_detention = [];
        $this->assigned_private_complaints = [];
        $this->assigned_old_dpp_cases = [];
        $this->disposed_criminal_charges = [];
        $this->disposed_remand_applications = [];
        $this->disposed_continued_detention = [];
        $this->disposed_private_complaints = [];
        $this->disposed_old_dpp_cases = [];
        // High Court
        $this->assigned_criminal_cases_hc = [];
        $this->assigned_bail_applications_hc = [];
        $this->assigned_criminal_appeals_hc = [];
        $this->disposed_criminal_cases_hc = [];
        $this->disposed_bail_applications_hc = [];
        $this->disposed_criminal_appeals_hc = [];
        $this->role = Auth::user()->roles->first()->name;
    }

    // Assigned - Criminal Charges
    #[On('assigned-criminal-charges-selected')]
    public function assignedCriminalChargesSelected($selectedCases)
    {
        $this->assigned_criminal_charges = collect($selectedCases)->toArray();
        $this->dispatch(
            'cases-updated',
            $this->assigned_criminal_charges,
            'assigned-criminal-charges',
        );
    }

    #[On('assigned-criminal-charges-removed')]
    public function assignedCriminalChargesRemoved($key)
    {
        $this->assigned_criminal_charges = collect(
            $this->assigned_criminal_charges,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'cases-updated',
            $this->assigned_criminal_charges,
            'assigned-criminal-charges',
        );
    }

    // Assigned - Remand Applications
    #[On('assigned-remand-applications-selected')]
    public function assignedRemandApplicationsSelected($selectedCases)
    {
        $this->assigned_remand_applications = collect(
            $selectedCases,
        )->toArray();
        $this->dispatch(
            'cases-updated',
            $this->assigned_remand_applications,
            'assigned-remand-applications',
        );
    }

    #[On('assigned-remand-applications-removed')]
    public function assignedRemandApplicationsRemoved($key)
    {
        $this->assigned_remand_applications = collect(
            $this->assigned_remand_applications,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'cases-updated',
            $this->assigned_remand_applications,
            'assigned-remand-applications',
        );
    }

    // Assigned - Continued Detention
    #[On('assigned-continued-detention-selected')]
    public function assignedContinuedDetentionSelected($selectedCases)
    {
        $this->assigned_continued_detention = collect(
            $selectedCases,
        )->toArray();
        $this->dispatch(
            'cases-updated',
            $this->assigned_continued_detention,
            'assigned-continued-detention',
        );
    }

    #[On('assigned-continued-detention-removed')]
    public function assignedContinuedDetentionRemoved($key)
    {
        $this->assigned_continued_detention = collect(
            $this->assigned_continued_detention,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'cases-updated',
            $this->assigned_continued_detention,
            'assigned-continued-detention',
        );
    }

    // Assigned - Private Complaints
    #[On('assigned-private-complaints-selected')]
    public function assignedPrivateComplaintsSelected($selectedCases)
    {
        $this->assigned_private_complaints = collect($selectedCases)->toArray();
        $this->dispatch(
            'cases-updated',
            $this->assigned_private_complaints,
            'assigned-private-complaints',
        );
    }

    #[On('assigned-private-complaints-removed')]
    public function assignedPrivateComplaintsRemoved($key)
    {
        $this->assigned_private_complaints = collect(
            $this->assigned_private_complaints,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'cases-updated',
            $this->assigned_private_complaints,
            'assigned-private-complaints',
        );
    }

    // Assigned - Old DPP Cases
    #[On('assigned-old-dpp-cases-selected')]
    public function assignedOldDppCasesSelected($selectedCases)
    {
        $this->assigned_old_dpp_cases = collect($selectedCases)->toArray();
        $this->dispatch(
            'cases-updated',
            $this->assigned_old_dpp_cases,
            'assigned-old-dpp-cases',
        );
    }

    #[On('assigned-old-dpp-cases-removed')]
    public function assignedOldDppCasesRemoved($key)
    {
        $this->assigned_old_dpp_cases = collect($this->assigned_old_dpp_cases)
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'cases-updated',
            $this->assigned_old_dpp_cases,
            'assigned-old-dpp-cases',
        );
    }

    // Disposed - Criminal Charges
    #[On('disposed-criminal-charges-selected')]
    public function disposedCriminalChargesSelected($selectedCases)
    {
        $this->disposed_criminal_charges = collect($selectedCases)->toArray();
        $this->dispatch(
            'cases-updated',
            $this->disposed_criminal_charges,
            'disposed-criminal-charges',
        );
    }

    #[On('disposed-criminal-charges-removed')]
    public function disposedCriminalChargesRemoved($key)
    {
        $this->disposed_criminal_charges = collect(
            $this->disposed_criminal_charges,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'cases-updated',
            $this->disposed_criminal_charges,
            'disposed-criminal-charges',
        );
    }

    // Disposed - Remand Applications
    #[On('disposed-remand-applications-selected')]
    public function disposedRemandApplicationsSelected($selectedCases)
    {
        $this->disposed_remand_applications = collect(
            $selectedCases,
        )->toArray();
        $this->dispatch(
            'cases-updated',
            $this->disposed_remand_applications,
            'disposed-remand-applications',
        );
    }

    #[On('disposed-remand-applications-removed')]
    public function disposedRemandApplicationsRemoved($key)
    {
        $this->disposed_remand_applications = collect(
            $this->disposed_remand_applications,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'cases-updated',
            $this->disposed_remand_applications,
            'disposed-remand-applications',
        );
    }

    // Disposed - Continued Detention
    #[On('disposed-continued-detention-selected')]
    public function disposedContinuedDetentionSelected($selectedCases)
    {
        $this->disposed_continued_detention = collect(
            $selectedCases,
        )->toArray();
        $this->dispatch(
            'cases-updated',
            $this->disposed_continued_detention,
            'disposed-continued-detention',
        );
    }

    #[On('disposed-continued-detention-removed')]
    public function disposedContinuedDetentionRemoved($key)
    {
        $this->disposed_continued_detention = collect(
            $this->disposed_continued_detention,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'cases-updated',
            $this->disposed_continued_detention,
            'disposed-continued-detention',
        );
    }

    // Disposed - Private Complaints
    #[On('disposed-private-complaints-selected')]
    public function disposedPrivateComplaintsSelected($selectedCases)
    {
        $this->disposed_private_complaints = collect($selectedCases)->toArray();
        $this->dispatch(
            'cases-updated',
            $this->disposed_private_complaints,
            'disposed-private-complaints',
        );
    }

    #[On('disposed-private-complaints-removed')]
    public function disposedPrivateComplaintsRemoved($key)
    {
        $this->disposed_private_complaints = collect(
            $this->disposed_private_complaints,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'cases-updated',
            $this->disposed_private_complaints,
            'disposed-private-complaints',
        );
    }

    // Disposed - Old DPP Cases
    #[On('disposed-old-dpp-cases-selected')]
    public function disposedOldDppCasesSelected($selectedCases)
    {
        $this->disposed_old_dpp_cases = collect($selectedCases)->toArray();
        $this->dispatch(
            'cases-updated',
            $this->disposed_old_dpp_cases,
            'disposed-old-dpp-cases',
        );
    }

    #[On('disposed-old-dpp-cases-removed')]
    public function disposedOldDppCasesRemoved($key)
    {
        $this->disposed_old_dpp_cases = collect($this->disposed_old_dpp_cases)
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'cases-updated',
            $this->disposed_old_dpp_cases,
            'disposed-old-dpp-cases',
        );
    }

    // High Court - Assigned Criminal Cases
    #[On('assigned-criminal-cases-hc-selected')]
    public function assignedCriminalCasesHcSelected($selectedCases)
    {
        $this->assigned_criminal_cases_hc = collect($selectedCases)->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->assigned_criminal_cases_hc,
            'assigned-criminal-cases-hc',
        );
    }

    #[On('assigned-criminal-cases-hc-removed')]
    public function assignedCriminalCasesHcRemoved($key)
    {
        $this->assigned_criminal_cases_hc = collect(
            $this->assigned_criminal_cases_hc,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->assigned_criminal_cases_hc,
            'assigned-criminal-cases-hc',
        );
    }

    // High Court - Assigned Bail Applications
    #[On('assigned-bail-applications-hc-selected')]
    public function assignedBailApplicationsHcSelected($selectedCases)
    {
        $this->assigned_bail_applications_hc = collect(
            $selectedCases,
        )->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->assigned_bail_applications_hc,
            'assigned-bail-applications-hc',
        );
    }

    #[On('assigned-bail-applications-hc-removed')]
    public function assignedBailApplicationsHcRemoved($key)
    {
        $this->assigned_bail_applications_hc = collect(
            $this->assigned_bail_applications_hc,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->assigned_bail_applications_hc,
            'assigned-bail-applications-hc',
        );
    }

    // High Court - Assigned Criminal Appeals
    #[On('assigned-criminal-appeals-hc-selected')]
    public function assignedCriminalAppealsHcSelected($selectedCases)
    {
        $this->assigned_criminal_appeals_hc = collect(
            $selectedCases,
        )->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->assigned_criminal_appeals_hc,
            'assigned-criminal-appeals-hc',
        );
    }

    #[On('assigned-criminal-appeals-hc-removed')]
    public function assignedCriminalAppealsHcRemoved($key)
    {
        $this->assigned_criminal_appeals_hc = collect(
            $this->assigned_criminal_appeals_hc,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->assigned_criminal_appeals_hc,
            'assigned-criminal-appeals-hc',
        );
    }

    // High Court - Disposed Criminal Cases
    #[On('disposed-criminal-cases-hc-selected')]
    public function disposedCriminalCasesHcSelected($selectedCases)
    {
        $this->disposed_criminal_cases_hc = collect($selectedCases)->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->disposed_criminal_cases_hc,
            'disposed-criminal-cases-hc',
        );
    }

    #[On('disposed-criminal-cases-hc-removed')]
    public function disposedCriminalCasesHcRemoved($key)
    {
        $this->disposed_criminal_cases_hc = collect(
            $this->disposed_criminal_cases_hc,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->disposed_criminal_cases_hc,
            'disposed-criminal-cases-hc',
        );
    }

    // High Court - Disposed Bail Applications
    #[On('disposed-bail-applications-hc-selected')]
    public function disposedBailApplicationsHcSelected($selectedCases)
    {
        $this->disposed_bail_applications_hc = collect(
            $selectedCases,
        )->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->disposed_bail_applications_hc,
            'disposed-bail-applications-hc',
        );
    }

    #[On('disposed-bail-applications-hc-removed')]
    public function disposedBailApplicationsHcRemoved($key)
    {
        $this->disposed_bail_applications_hc = collect(
            $this->disposed_bail_applications_hc,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->disposed_bail_applications_hc,
            'disposed-bail-applications-hc',
        );
    }

    // High Court - Disposed Criminal Appeals
    #[On('disposed-criminal-appeals-hc-selected')]
    public function disposedCriminalAppealsHcSelected($selectedCases)
    {
        $this->disposed_criminal_appeals_hc = collect(
            $selectedCases,
        )->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->disposed_criminal_appeals_hc,
            'disposed-criminal-appeals-hc',
        );
    }

    #[On('disposed-criminal-appeals-hc-removed')]
    public function disposedCriminalAppealsHcRemoved($key)
    {
        $this->disposed_criminal_appeals_hc = collect(
            $this->disposed_criminal_appeals_hc,
        )
            ->forget($key)
            ->values()
            ->toArray();
        $this->dispatch(
            'court-cases-updated',
            $this->disposed_criminal_appeals_hc,
            'disposed-criminal-appeals-hc',
        );
    }

    #[Computed]
    public function recipients()
    {
        $query = User::query();
        foreach ($this->getAccessControlModels('create return') as $item) {
            $query->orWhere('profileable_type', $item);
        }

        return $query
            ->get()
            ->map(
                fn ($user) => [
                    'id' => $user->id,
                    'name' => $user->profile->fullName(),
                ],
            )
            ->toArray();
    }

    public function isMagistrateCourt()
    {
        return str_contains($this->role, 'magistrate-court');
    }

    public function isHighCourt()
    {
        return str_contains($this->role, 'high-court');
    }

    public function submit()
    {
        $this->validate();

        $returnData = [
            'title' => $this->title,
            'return_type_id' => $this->type,
            'recipient_id' => $this->recipient,
            'started_at' => $this->start_date,
            'ended_at' => $this->end_date,
            'quarter_id' => $this->quarter,
            'court_name' => $this->court_name,
        ];

        // Add Magistrate Court specific fields
        if ($this->isMagistrateCourt()) {
            $returnData = array_merge($returnData, [
                'magistrate_name' => $this->magistrate_name,
                'bf_criminal_charges' => $this->bf_criminal_charges,
                'bf_remand_applications' => $this->bf_remand_applications,
                'bf_continued_detention' => $this->bf_continued_detention,
                'bf_private_complaints' => $this->bf_private_complaints,
                'bf_old_dpp_cases' => $this->bf_old_dpp_cases,
                'pending_criminal_charges' => $this->pending_criminal_charges,
                'pending_remand_applications' => $this->pending_remand_applications,
                'pending_continued_detention' => $this->pending_continued_detention,
                'pending_private_complaints' => $this->pending_private_complaints,
                'pending_old_dpp_cases' => $this->pending_old_dpp_cases,
            ]);
        }

        // Add High Court specific fields
        if ($this->isHighCourt()) {
            $returnData = array_merge($returnData, [
                'judge_name' => $this->judge_name,
                'judicial_division' => $this->judicial_division,
                'bf_criminal_cases_hc' => $this->bf_criminal_cases_hc,
                'bf_bail_applications' => $this->bf_bail_applications,
                'bf_criminal_appeals' => $this->bf_criminal_appeals,
                'pending_criminal_cases_hc' => $this->pending_criminal_cases_hc,
                'pending_bail_applications' => $this->pending_bail_applications,
                'pending_criminal_appeals' => $this->pending_criminal_appeals,
            ]);
        }

        $return = Auth::user()->profile->returns()->create($returnData);

        // Determine which case relationship to use
        if ($this->isHighCourt()) {
            $query = $return->courtCases();
        } else {
            $query = $return->cases();
        }

        // Attach assigned cases (Part B) by category - Magistrate Court
        if ($this->isMagistrateCourt()) {
            $assignedCategories = [
                'assigned_criminal_charges' => 'Criminal Case',
                'assigned_remand_applications' => 'Remand Application',
                'assigned_continued_detention' => 'Continued Detention',
                'assigned_private_complaints' => 'Private Complaints',
                'assigned_old_dpp_cases' => 'Old DPP Case',
            ];

            foreach ($assignedCategories as $property => $categoryName) {
                if (! empty($this->$property)) {
                    foreach ($this->$property as $case) {
                        $query->attach($case['id'], [
                            'section_type' => 'assigned',
                            'category_type' => $categoryName,
                        ]);
                    }
                }
            }

            // Attach disposed cases (Part C) by category - Magistrate Court
            $disposedCategories = [
                'disposed_criminal_charges' => 'Criminal Case',
                'disposed_remand_applications' => 'Remand Application',
                'disposed_continued_detention' => 'Continued Detention',
                'disposed_private_complaints' => 'Private Complaints',
                'disposed_old_dpp_cases' => 'Old DPP Case',
            ];

            foreach ($disposedCategories as $property => $categoryName) {
                if (! empty($this->$property)) {
                    foreach ($this->$property as $case) {
                        $query->attach($case['id'], [
                            'section_type' => 'disposed',
                            'category_type' => $categoryName,
                        ]);
                    }
                }
            }
        }

        // Attach files
        if ($this->files) {
            $return->files()->createMany(
                collect($this->files)
                    ->map(
                        fn ($file) => [
                            'path' => $this->temporaryUploadedFile($file),
                        ],
                    )
                    ->toArray(),
            );
        }

        // Notify recipient
        $recipient = User::find($this->recipient);
        if ($recipient) {
            $recipient->profile->notifications()->create([
                'title' => 'New Return Received',
                'message' => 'You have received a new return from '.
                    Auth::user()->profile->fullName(),
                'link' => route('returns.detail', ['id' => $return->id]),
            ]);
        }

        $this->reset();
        $this->dispatch('new_return_added', $return->toArray());
        sweetalert()->success('Return created successfully');
        $this->redirect(
            route('returns.detail', ['id' => $return->id]),
            navigate: true,
        );
    }

    #[Computed]
    public function types()
    {
        return ReturnType::all(['id', 'name']);
    }

    #[Computed]
    public function quarters()
    {
        return Quarter::all(['id', 'name']);
    }

    public function render()
    {
        return view('livewire.app.returns.create');
    }

    protected function rules()
    {
        $baseRules = [
            'title' => ['required'],
            'type' => ['required'],
            'start_date' => ['required'],
            'end_date' => ['required'],
            'recipient' => ['required'],
            'quarter' => ['nullable'],
            'court_name' => ['required'],
        ];

        // Magistrate Court specific rules
        if ($this->isMagistrateCourt()) {
            $baseRules = array_merge($baseRules, [
                'magistrate_name' => ['required'],
                'bf_criminal_charges' => ['required', 'integer', 'min:0'],
                'bf_remand_applications' => ['required', 'integer', 'min:0'],
                'bf_continued_detention' => ['required', 'integer', 'min:0'],
                'bf_private_complaints' => ['required', 'integer', 'min:0'],
                'bf_old_dpp_cases' => ['required', 'integer', 'min:0'],
                'pending_criminal_charges' => ['required', 'integer', 'min:0'],
                'pending_remand_applications' => [
                    'required',
                    'integer',
                    'min:0',
                ],
                'pending_continued_detention' => [
                    'required',
                    'integer',
                    'min:0',
                ],
                'pending_private_complaints' => [
                    'required',
                    'integer',
                    'min:0',
                ],
                'pending_old_dpp_cases' => ['required', 'integer', 'min:0'],
            ]);
        }

        // High Court specific rules
        if ($this->isHighCourt()) {
            $baseRules = array_merge($baseRules, [
                'judge_name' => ['required'],
                'judicial_division' => ['required'],
                'bf_criminal_cases_hc' => ['required', 'integer', 'min:0'],
                'bf_bail_applications' => ['required', 'integer', 'min:0'],
                'bf_criminal_appeals' => ['required', 'integer', 'min:0'],
                'pending_criminal_cases_hc' => ['required', 'integer', 'min:0'],
                'pending_bail_applications' => ['required', 'integer', 'min:0'],
                'pending_criminal_appeals' => ['required', 'integer', 'min:0'],
            ]);
        }

        return $baseRules;
    }
}
