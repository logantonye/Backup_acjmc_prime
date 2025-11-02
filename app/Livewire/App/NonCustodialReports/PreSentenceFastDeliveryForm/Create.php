<?php

namespace App\Livewire\App\NonCustodialReports\PreSentenceFastDeliveryForm;

use App\Concerns\AccessControl;
use App\Concerns\ValidatesDateInputs;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Create extends Component
{
    use AccessControl;
    use ValidatesDateInputs;

    // Court and Officer Information
    public string $court_name = '';

    public string $officer_name = '';

    public string $officer_rank = '';

    public string $office_address = '';

    public string $information_sources = '';

    // Defendant Information
    public string $defendant_name = '';

    public string $residential_address = '';

    // Personal and Case Information
    public string $date_of_birth = '';

    public int $age = 0;

    public string $gender = '';

    public string $charge_number = '';

    public string $arresting_agency = '';

    public string $previous_conviction = '';

    public string $conviction_details = '';

    public string $accepts_responsibility = '';

    public string $offence_summary = '';

    // Analysis and Recommendations
    public string $offending_pattern = '';

    public string $motivated_to_comply = '';

    public string $victim_issues = '';

    public string $offending_analysis = '';

    public string $employment_status = '';

    public string $employment_details = '';

    public string $marital_status = '';

    public int $children_count = 0;

    public string $background_info = '';

    public string $support_factors = '';

    public string $officer_conclusion = '';

    public string $adjournment_details = '';

    public string $submission_date = '';

    protected array $dateInputFields = [
        'date_of_birth',
        'submission_date',
    ];

    public function mount()
    {
        $this->authorize('create non custodial report');
    }

    protected function rules(): array
    {
        return [
            // Court and Officer Information (Required)
            'court_name' => 'required|string|max:255',
            'officer_name' => 'required|string|max:255',
            'officer_rank' => 'required|string|max:255',
            'office_address' => 'required|string|max:2000',
            'information_sources' => 'required|string|max:2000',

            // Defendant Information (Required)
            'defendant_name' => 'required|string|max:255',
            'residential_address' => 'required|string|max:2000',

            // Personal and Case Information (Required)
            'date_of_birth' => 'required|date|before:today',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:male,female,other',
            'charge_number' => 'required|string|max:255',
            'arresting_agency' => 'required|string|max:255',
            'previous_conviction' => 'required|in:yes,no,dont_know',
            'conviction_details' => 'nullable|string|max:2000',
            'accepts_responsibility' => 'required|in:yes,no',
            'offence_summary' => 'required|string|max:2000',

            // Analysis and Recommendations (Required)
            'offending_pattern' => 'required|string|max:2000',
            'motivated_to_comply' => 'required|in:yes,no',
            'victim_issues' => 'required|string|max:2000',
            'offending_analysis' => 'required|string|max:2000',
            'employment_status' => 'required|in:employed,self_employed,unemployed,student,other',
            'employment_details' => 'nullable|string|max:2000',
            'marital_status' => 'required|in:married,widow,widower,single,divorced',
            'children_count' => 'required|integer|min:0',
            'background_info' => 'nullable|string|max:2000',
            'support_factors' => 'nullable|string|max:2000',
            'officer_conclusion' => 'nullable|string|max:2000',
            'adjournment_details' => 'nullable|string|max:2000',
            'submission_date' => 'required|date',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $model = Auth::user()->profile->preSentenceFastDeliveryForms()->create([
            'court_name' => $this->court_name,
            'officer_name' => $this->officer_name,
            'officer_rank' => $this->officer_rank,
            'office_address' => $this->office_address,
            'information_sources' => $this->information_sources,
            'defendant_name' => $this->defendant_name,
            'residential_address' => $this->residential_address,
            'date_of_birth' => $this->date_of_birth,
            'age' => $this->age,
            'gender' => $this->gender,
            'charge_number' => $this->charge_number,
            'arresting_agency' => $this->arresting_agency,
            'previous_conviction' => $this->previous_conviction,
            'conviction_details' => $this->conviction_details,
            'accepts_responsibility' => $this->accepts_responsibility,
            'offence_summary' => $this->offence_summary,
            'offending_pattern' => $this->offending_pattern,
            'motivated_to_comply' => $this->motivated_to_comply,
            'victim_issues' => $this->victim_issues,
            'offending_analysis' => $this->offending_analysis,
            'employment_status' => $this->employment_status,
            'employment_details' => $this->employment_details,
            'marital_status' => $this->marital_status,
            'children_count' => $this->children_count,
            'background_info' => $this->background_info,
            'support_factors' => $this->support_factors,
            'officer_conclusion' => $this->officer_conclusion,
            'adjournment_details' => $this->adjournment_details,
            'submission_date' => $this->submission_date,
        ]);

        flash()->success('Pre-Sentence Fast Delivery Form created successfully!');
        $this->redirect(route('non-custodial-reports.pre-sentence-fast-delivery-form.detail', ['id' => $model->id]));
    }

    public function updated($propertyName): void
    {
        $rules = $this->rules();
        if (isset($rules[$propertyName])) {
            $this->validateOnly($propertyName);
        }
    }

    public function render()
    {
        return view('livewire.app.non-custodial-reports.pre-sentence-fast-delivery-form.create');
    }
}
