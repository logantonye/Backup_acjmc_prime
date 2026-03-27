<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class PreSentenceSupervisionIntakeForm extends Model
{
    protected $table = 'nc_intake_forms';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
        // Officer Information
        'officer_name',
        'officer_rank',
        'officer_phone',
        // Defendant Information
        'defendant_name',
        'offences',
        'charge_numbers',
        'arrest_date',
        'arrest_place',
        // Personal Information
        'date_of_birth',
        'age',
        'gender',
        'address',
        // Location Information
        'nationality',
        'state_origin',
        'lga',
        'town',
        // Contact & Employment Information
        'phone',
        'email',
        'arresting_agency',
        'employment_status',
        'employer_details',
        'annual_income',
        // Family Information
        'marital_status',
        'spouse_name',
        'spouse_address',
        'spouse_phone',
        'children_count',
        // Next of Kin Information
        'next_of_kin',
        'nok_address',
        'nok_phone',
        // Additional Information
        'previous_conviction',
        'conviction_details',
        'previous_sanctions',
        'health_issues',
        'mental_health_history',
        'medical_contact',
        'background_info',
        'support_factors',
        'court_decision',
        'further_reports',
        'additional_comments',
        'supervision_date',
    ];

    protected function casts(): array
    {
        return [
            'arrest_date' => 'date',
            'date_of_birth' => 'date',
            'supervision_date' => 'date',
            'age' => 'integer',
            'children_count' => 'integer',
            'annual_income' => 'decimal:2',
        ];
    }

    public function reportable()
    {
        return $this->morphTo();
    }
}
