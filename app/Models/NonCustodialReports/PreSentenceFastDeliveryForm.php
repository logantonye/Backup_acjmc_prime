<?php

namespace App\Models\NonCustodialReports;

use Illuminate\Database\Eloquent\Model;

class PreSentenceFastDeliveryForm extends Model
{
    protected $table = 'nc_fast_delivery_forms';

    protected $fillable = [
        'reportable_id',
        'reportable_type',
        // Court and Officer Information
        'court_name',
        'officer_name',
        'officer_rank',
        'office_address',
        'information_sources',
        // Defendant Information
        'defendant_name',
        'residential_address',
        // Personal and Case Information
        'date_of_birth',
        'age',
        'gender',
        'charge_number',
        'arresting_agency',
        'previous_conviction',
        'conviction_details',
        'accepts_responsibility',
        'offence_summary',
        // Analysis and Recommendations
        'offending_pattern',
        'motivated_to_comply',
        'victim_issues',
        'offending_analysis',
        'employment_status',
        'employment_details',
        'marital_status',
        'children_count',
        'background_info',
        'support_factors',
        'officer_conclusion',
        'adjournment_details',
        'submission_date',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'submission_date' => 'date',
            'age' => 'integer',
            'children_count' => 'integer',
        ];
    }

    public function reportable()
    {
        return $this->morphTo();
    }
}
