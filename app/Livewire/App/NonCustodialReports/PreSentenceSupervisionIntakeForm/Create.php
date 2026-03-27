<?php

namespace App\Livewire\App\NonCustodialReports\PreSentenceSupervisionIntakeForm;

use App\Concerns\ValidatesDateInputs;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Create extends Component
{
    use ValidatesDateInputs;

    // Officer Information
    public string $officer_name = '';

    public string $officer_rank = '';

    public string $officer_phone = '';

    // Defendant Information
    public string $defendant_name = '';

    public string $offences = '';

    public string $charge_numbers = '';

    public string $arrest_date = '';

    public string $arrest_place = '';

    // Personal Information
    public string $date_of_birth = '';

    public int $age = 0;

    public string $gender = '';

    public string $address = '';

    // Location Information
    public string $nationality = '';

    public string $state_origin = '';

    public string $lga = '';

    public string $town = '';

    // Contact & Employment Information
    public string $phone = '';

    public string $email = '';

    public string $arresting_agency = '';

    public string $employment_status = '';

    public string $employer_details = '';

    public float $annual_income = 0.0;

    // Family Information
    public string $marital_status = '';

    public string $spouse_name = '';

    public string $spouse_address = '';

    public string $spouse_phone = '';

    public int $children_count = 0;

    // Next of Kin Information
    public string $next_of_kin = '';

    public string $nok_address = '';

    public string $nok_phone = '';

    // Additional Information
    public string $previous_conviction = '';

    public string $conviction_details = '';

    public string $previous_sanctions = '';

    public string $health_issues = '';

    public string $mental_health_history = '';

    public string $medical_contact = '';

    public string $background_info = '';

    public string $support_factors = '';

    public string $court_decision = '';

    public string $further_reports = '';

    public string $additional_comments = '';

    public string $supervision_date = '';

    protected array $dateInputFields = [
        'arrest_date',
        'date_of_birth',
        'supervision_date',
    ];

    protected function rules(): array
    {
        return [
            // Officer Information (Required)
            'officer_name' => 'required|string|max:255',
            'officer_rank' => 'required|string|max:255',
            'officer_phone' => 'required|string|max:20',

            // Defendant Information (Required)
            'defendant_name' => 'required|string|max:255',
            'offences' => 'required|string|max:500',
            'charge_numbers' => 'required|string|max:255',
            'arrest_date' => 'required|date',
            'arrest_place' => 'required|string|max:255',

            // Personal Information (Required)
            'date_of_birth' => 'required|date|before:today',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:male,female,other',
            'address' => 'required|string|max:500',

            // Location Information (Required)
            'nationality' => 'required|string|max:100',
            'state_origin' => 'required|string|max:100',
            'lga' => 'required|string|max:100',
            'town' => 'required|string|max:100',

            // Contact & Employment Information
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'arresting_agency' => 'required|string|max:255',
            'employment_status' => 'required|in:employed,self_employed,unemployed,student,other',
            'employer_details' => 'nullable|string|max:500',
            'annual_income' => 'nullable|numeric|min:0',

            // Family Information
            'marital_status' => 'required|in:married,single,divorced,widow,widower',
            'spouse_name' => 'nullable|string|max:255',
            'spouse_address' => 'nullable|string|max:500',
            'spouse_phone' => 'nullable|string|max:20',
            'children_count' => 'required|integer|min:0',

            // Next of Kin Information (Required)
            'next_of_kin' => 'required|string|max:255',
            'nok_address' => 'required|string|max:500',
            'nok_phone' => 'required|string|max:20',

            // Additional Information (Required)
            'previous_conviction' => 'required|in:yes,no',
            'conviction_details' => 'nullable|string|max:2000',
            'previous_sanctions' => 'nullable|string|max:2000',
            'health_issues' => 'nullable|string|max:2000',
            'mental_health_history' => 'nullable|string|max:2000',
            'medical_contact' => 'nullable|string|max:2000',
            'background_info' => 'nullable|string|max:2000',
            'support_factors' => 'nullable|string|max:2000',
            'court_decision' => 'nullable|string|max:2000',
            'further_reports' => 'nullable|string|max:2000',
            'additional_comments' => 'nullable|string|max:2000',
            'supervision_date' => 'required|date',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $model = Auth::user()->profile->preSentenceSupervisionIntakeForms()->create([
            'officer_name' => $this->officer_name,
            'officer_rank' => $this->officer_rank,
            'officer_phone' => $this->officer_phone,
            'defendant_name' => $this->defendant_name,
            'offences' => $this->offences,
            'charge_numbers' => $this->charge_numbers,
            'arrest_date' => $this->arrest_date,
            'arrest_place' => $this->arrest_place,
            'date_of_birth' => $this->date_of_birth,
            'age' => $this->age,
            'gender' => $this->gender,
            'address' => $this->address,
            'nationality' => $this->nationality,
            'state_origin' => $this->state_origin,
            'lga' => $this->lga,
            'town' => $this->town,
            'phone' => $this->phone,
            'email' => $this->email,
            'arresting_agency' => $this->arresting_agency,
            'employment_status' => $this->employment_status,
            'employer_details' => $this->employer_details,
            'annual_income' => $this->annual_income,
            'marital_status' => $this->marital_status,
            'spouse_name' => $this->spouse_name,
            'spouse_address' => $this->spouse_address,
            'spouse_phone' => $this->spouse_phone,
            'children_count' => $this->children_count,
            'next_of_kin' => $this->next_of_kin,
            'nok_address' => $this->nok_address,
            'nok_phone' => $this->nok_phone,
            'previous_conviction' => $this->previous_conviction,
            'conviction_details' => $this->conviction_details,
            'previous_sanctions' => $this->previous_sanctions,
            'health_issues' => $this->health_issues,
            'mental_health_history' => $this->mental_health_history,
            'medical_contact' => $this->medical_contact,
            'background_info' => $this->background_info,
            'support_factors' => $this->support_factors,
            'court_decision' => $this->court_decision,
            'further_reports' => $this->further_reports,
            'additional_comments' => $this->additional_comments,
            'supervision_date' => $this->supervision_date,
        ]);
        flash()->success('Pre-Sentence Supervision Intake Form created successfully!');
        $this->redirect(route('non-custodial-reports.pre-sentence-supervision-intake-form.detail', ['id' => $model->id]));
    }

    public function render()
    {
        return view('livewire.app.non-custodial-reports.pre-sentence-supervision-intake-form.create');
    }
}
