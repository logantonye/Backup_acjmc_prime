<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\NonCustodialConvict;
use App\Models\NonCustodialReports\CaseManagementPlan;
use App\Models\NonCustodialReports\ConsentForm;
use App\Models\NonCustodialReports\FailureToObserveConditionForm;
use App\Models\NonCustodialReports\FinalWarningOfBreachProceeding;
use App\Models\NonCustodialReports\NonCustodialSentenceBreachForm;
use App\Models\NonCustodialReports\NonCustodialSentenceCompletionForm;
use App\Models\NonCustodialReports\NonCustodialSentenceProgressReport;
use App\Models\NonCustodialReports\NonCustodialServiceRecord;
use App\Models\NonCustodialReports\PreSentenceFastDeliveryForm;
use App\Models\NonCustodialReports\PreSentenceSupervisionIntakeForm;
use App\Models\NonCustodialReports\RestorationInterventionScreeningForm;
use App\Models\NonCustodialReports\SameDayCommunityServiceAssessmentForm;
use App\Models\NonCustodialReports\WarningLetter;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class NonCustodial extends Model
{
    use ProfileNameTrait, SharedRelations;

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'location',
    ];

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function convicts()
    {
        return $this->morphMany(NonCustodialConvict::class, 'convictable');
    }

    public function user()
    {
        return $this->morphOne(User::class, 'profileable');
    }

    // Non-Custodial Report Forms
    public function preSentenceSupervisionIntakeForms()
    {
        return $this->morphMany(PreSentenceSupervisionIntakeForm::class, 'reportable');
    }

    public function preSentenceFastDeliveryForms()
    {
        return $this->morphMany(PreSentenceFastDeliveryForm::class, 'reportable');
    }

    public function nonCustodialSentenceProgressReports()
    {
        return $this->morphMany(NonCustodialSentenceProgressReport::class, 'reportable');
    }

    public function nonCustodialSentenceBreachForms()
    {
        return $this->morphMany(NonCustodialSentenceBreachForm::class, 'reportable');
    }

    public function nonCustodialSentenceCompletionForms()
    {
        return $this->morphMany(NonCustodialSentenceCompletionForm::class, 'reportable');
    }

    public function sameDayCommunityServiceAssessmentForms()
    {
        return $this->morphMany(SameDayCommunityServiceAssessmentForm::class, 'reportable');
    }

    public function consentForms()
    {
        return $this->morphMany(ConsentForm::class, 'reportable');
    }

    public function caseManagementPlans()
    {
        return $this->morphMany(CaseManagementPlan::class, 'reportable');
    }

    public function nonCustodialServiceRecords()
    {
        return $this->morphMany(NonCustodialServiceRecord::class, 'reportable');
    }

    public function warningLetters()
    {
        return $this->morphMany(WarningLetter::class, 'reportable');
    }

    public function finalWarningOfBreachProceedings()
    {
        return $this->morphMany(FinalWarningOfBreachProceeding::class, 'reportable');
    }

    public function failureToObserveConditionForms()
    {
        return $this->morphMany(FailureToObserveConditionForm::class, 'reportable');
    }

    public function restorationInterventionScreeningForms()
    {
        return $this->morphMany(RestorationInterventionScreeningForm::class, 'reportable');
    }
}
