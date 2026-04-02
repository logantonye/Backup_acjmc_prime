<?php

namespace App\Concerns;

use App\Models\CaseFile;
use App\Models\Cases;
use App\Models\Complaint;
use App\Models\Convict;
use App\Models\CourtCase;
use App\Models\DppCaseFile;
use App\Models\DppInformationFiled;
use App\Models\DppLegalAdvice;
use App\Models\History;
use App\Models\InformationFiled;
use App\Models\Inmate;
use App\Models\LegalAdvice;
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
use App\Models\Party;
use App\Models\PodReport;
use App\Models\Report;
use App\Models\Returns;
use App\Models\Suspect;
use App\Models\User;
use App\Models\Victim;
use App\Models\Witness;
use Illuminate\Support\Facades\Auth;

trait AccessControl
{
    private ?array $accessSuspectsQueryModels = null;

    private ?array $accessVictimsQueryModels = null;

    private ?array $accessWitnessesQueryModels = null;

    private ?array $accessDivisionsQueryModels = null;

    private ?array $accessComplaintsQueryModels = null;

    private ?array $accessReportsQueryModels = null;

    private ?array $accessComplaintsTransferredQueryModels = null;

    private ?array $accessHistoriesQueryModels = null;

    private ?array $accessMessageProfileQueryModels = null;

    private ?array $accessCasesQueryModels = null;

    private ?array $accessPartiesQueryModels = null;

    private ?array $accessConvictsQueryModels = null;

    private ?array $accessCourtCasesQueryModels = null;

    private ?array $accessInmatesQueryModels = null;

    private ?array $accessReturnsQueryModels = null;

    private ?array $accessNonCustodialConvictsQueryModels = null;

    private ?array $accessCaseFilesQueryModels = null;

    private ?array $accessDppCaseFilesQueryModels = null;

    private ?array $accessLegalAdviceQueryModels = null;

    private ?array $accessPodReportsQueryModels = null;

    private ?array $accessOldCasesQueryModels = null;

    private ?array $accessDppLegalAdvicesQueryModels = null;

    private ?array $accessInformationFiledQueryModels = null;

    private ?array $accessDppInformationFiledQueryModels = null;

    // Non custodial reports properties
    private ?array $accessPreSentenceSupervisionIntakeFormQueryModels = null;

    private ?array $accessPreSentenceFastDeliveryFormQueryModels = null;

    private ?array $accessNonCustodialSentenceProgressReportQueryModels = null;

    private ?array $accessNonCustodialSentenceBreachFormQueryModels = null;

    private ?array $accessNonCustodialSentenceCompletionFormQueryModels = null;

    private ?array $accessSameDayCommunityServiceAssessmentFormQueryModels = null;

    private ?array $accessConsentFormQueryModels = null;

    private ?array $accessCaseManagementPlanQueryModels = null;

    private ?array $accessNonCustodialServiceRecordQueryModels = null;

    private ?array $accessWarningLetterQueryModels = null;

    private ?array $accessFinalWarningOfBreachProceedingQueryModels = null;

    private ?array $accessRestorationInterventionScreeningFormQueryModels = null;

    private ?array $accessFailureToObserveConditionFormQueryModels = null;

    // Non custodial reports properties and methods

    public function getDppInformationFiledQuery()
    {
        if (is_null($this->accessDppInformationFiledQueryModels)) {
            $this->accessDppInformationFiledQueryModels = $this->getAccessControlModels('view dpp legal advice');
        }

        abort_if(empty($this->accessDppInformationFiledQueryModels), 403);

        return DppInformationFiled::query()->whereIn('fileable_type', $this->accessDppInformationFiledQueryModels);
    }

    public function getInformationFiledQuery()
    {
        if (is_null($this->accessInformationFiledQueryModels)) {
            $this->accessInformationFiledQueryModels = $this->getAccessControlModels('view legal advice');
        }
        abort_if(empty($this->accessInformationFiledQueryModels), 403);

        return InformationFiled::query()->whereIn('fileable_type', $this->accessInformationFiledQueryModels);
    }

    public function getDppLegalAdvicesQuery()
    {
        if (is_null($this->accessDppLegalAdvicesQueryModels)) {
            $this->accessDppLegalAdvicesQueryModels = $this->getAccessControlModels('view dpp legal advice');
        }

        abort_if(empty($this->accessDppLegalAdvicesQueryModels), 403);

        return DppLegalAdvice::query()
            ->whereIn('sendable_type', $this->accessDppLegalAdvicesQueryModels)
            ->orWhereIn('receivable_type', $this->accessDppLegalAdvicesQueryModels);
    }

    public function getOldCasesQuery()
    {
        if (is_null($this->accessOldCasesQueryModels)) {
            $this->accessOldCasesQueryModels = $this->getAccessControlModels('view old case files');
        }
        if (empty($this->accessOldCasesQueryModels)) {
            return Auth::user()->profile->oldCases();
        }

        return LegalAdvice::query()->old()
            ->whereIn('sendable_type', $this->accessOldCasesQueryModels)
            ->orWhereIn('forwardable_type', $this->accessOldCasesQueryModels)
            ->orWhereIn('receivable_type', $this->accessOldCasesQueryModels);
    }

    public function getPodReportsQuery()
    {
        if (is_null($this->accessPodReportsQueryModels)) {
            $this->accessPodReportsQueryModels = $this->getAccessControlModels('view pod reports');
        }
        if (empty($this->accessPodReportsQueryModels)) {
            return Auth::user()->profile->podReports();
        }

        return PodReport::query()->whereIn('reportable_type', $this->accessPodReportsQueryModels);
    }

    public function getLegalAdvicesQuery()
    {
        if (is_null($this->accessLegalAdviceQueryModels)) {
            $this->accessLegalAdviceQueryModels = $this->getAccessControlModels('view legal advice');
        }
        abort_if(empty($this->accessLegalAdviceQueryModels), 403);

        return LegalAdvice::query()
            ->where(function ($query) {
                $query->whereIn('sendable_type', $this->accessLegalAdviceQueryModels)
                    ->orWhereIn('forwardable_type', $this->accessLegalAdviceQueryModels)
                    ->orWhereIn('receivable_type', $this->accessLegalAdviceQueryModels);
            });
    }

    public function getCaseFilesQuery()
    {
        if (is_null($this->accessCaseFilesQueryModels)) {
            $this->accessCaseFilesQueryModels = $this->getAccessControlModels('view case file');
        }

        if (empty($this->accessCaseFilesQueryModels)) {
            // Only return profile's caseFiles if the profile has the caseFiles() method
            if (method_exists(Auth::user()->profile, 'caseFiles')) {
                return Auth::user()->profile->caseFiles();
            }

            // Return empty query if profile doesn't have caseFiles relationship
            return CaseFile::query()->whereRaw('1 = 0');
        }

        $accessibleTypes = $this->accessCaseFilesQueryModels;

        return CaseFile::query()
            ->where(function ($query) use ($accessibleTypes) {
                $query->whereIn('fileable_type', $accessibleTypes)
                    ->orWhereIn('forwardable_type', $accessibleTypes)
                    ->orWhereIn('receivable_type', $accessibleTypes);
            });
    }

    public function getDppCaseFilesQuery()
    {
        if (is_null($this->accessDppCaseFilesQueryModels)) {
            $this->accessDppCaseFilesQueryModels = $this->getAccessControlModels('view dpp case file');
        }
        abort_if(empty($this->accessDppCaseFilesQueryModels), 403);

        return DppCaseFile::query()
            ->whereIn('sendable_type', $this->accessDppCaseFilesQueryModels)
            ->orWhereIn('receivable_type', $this->accessDppCaseFilesQueryModels);
    }

    public function getNonCustodialConvictsQuery()
    {
        if (is_null($this->accessNonCustodialConvictsQueryModels)) {
            $this->accessNonCustodialConvictsQueryModels = $this->getAccessControlModels('view non custodial convicts');
        }
        if (empty($this->accessNonCustodialConvictsQueryModels)) {
            return Auth::user()->profile->convicts();
        }

        return NonCustodialConvict::query()->whereIn('convictable_type', $this->accessNonCustodialConvictsQueryModels);
    }

    public function getReturnsQuery()
    {
        if (is_null($this->accessReturnsQueryModels)) {
            $this->accessReturnsQueryModels = $this->getAccessControlModels('view returns');
        }
        if (empty($this->accessReturnsQueryModels)) {
            // Only return profile's returns if the profile has the returns() method
            if (method_exists(Auth::user()->profile, 'returns')) {
                return Auth::user()->profile->returns();
            }

            // Return empty query if profile doesn't have returns relationship
            return Returns::query()->whereRaw('1 = 0');
        }

        return Returns::query()->whereIn('returnable_type', $this->accessReturnsQueryModels);
    }

    public function getInmatesQuery()
    {
        if (is_null($this->accessInmatesQueryModels)) {
            $this->accessInmatesQueryModels = $this->getAccessControlModels('view inmates');
        }
        if (empty($this->accessInmatesQueryModels)) {
            return Auth::user()->profile->inmates();
        }

        return Inmate::query()->whereIn('inmateable_type', $this->accessInmatesQueryModels);
    }

    public function getConvictsQuery()
    {
        if (is_null($this->accessConvictsQueryModels)) {
            $this->accessConvictsQueryModels = $this->getAccessControlModels('view convicts');
        }
        if (empty($this->accessConvictsQueryModels)) {
            return Auth::user()->profile->convicts();
        }

        return Convict::query()->whereIn('convictable_type', $this->accessConvictsQueryModels);
    }

    public function getPartiesQuery()
    {
        if (is_null($this->accessPartiesQueryModels)) {
            $this->accessPartiesQueryModels = $this->getAccessControlModels('view parties');
        }
        if (empty($this->accessPartiesQueryModels)) {
            return Auth::user()->profile->parties();
        }

        return Party::query()->whereIn('partyable_type', $this->accessPartiesQueryModels);
    }

    public function getCourtCasesQuery()
    {
        if (is_null($this->accessCourtCasesQueryModels)) {
            $this->accessCourtCasesQueryModels = $this->getAccessControlModels('view court cases');
        }
        if (empty($this->accessCourtCasesQueryModels)) {
            // Only return profile's courtCases if the profile has the courtCases() method
            if (method_exists(Auth::user()->profile, 'courtCases')) {
                return Auth::user()->profile->courtCases();
            }

            // Return empty query if profile doesn't have courtCases relationship
            return CourtCase::query()->whereRaw('1 = 0');
        }

        return CourtCase::query()->whereIn('caseable_type', $this->accessCourtCasesQueryModels);
    }

    public function getCasesQuery()
    {
        if (is_null($this->accessCasesQueryModels)) {
            $this->accessCasesQueryModels = $this->getAccessControlModels('view cases');
        }
        if (empty($this->accessCasesQueryModels)) {
            // Only return profile's cases if the profile has the cases() method
            if (method_exists(Auth::user()->profile, 'cases')) {
                return Auth::user()->profile->cases();
            }

            // Return empty query if profile doesn't have cases relationship
            return Cases::query()->whereRaw('1 = 0');
        }

        return Cases::query()->whereIn('caseable_type', $this->accessCasesQueryModels);
    }

    public function getMessageProfilesQuery()
    {
        if (is_null($this->accessMessageProfileQueryModels)) {
            $this->accessMessageProfileQueryModels = $this->getAccessControlModels('message');
        }
        abort_if(empty($this->accessMessageProfileQueryModels), 403, 'You do not have access to any profiles for messaging.');

        return User::query()->whereIn('profileable_type', $this->accessMessageProfileQueryModels)->others();
    }

    public function getSuspectsQuery()
    {
        if (is_null($this->accessSuspectsQueryModels)) {
            $this->accessSuspectsQueryModels = $this->getAccessControlModels('view suspects');
        }
        if (empty($this->accessSuspectsQueryModels)) {
            return Auth::user()->profile->suspects();
        }

        return Suspect::query()->whereIn('profile_type', $this->accessSuspectsQueryModels);
    }

    public function getVictimsQuery()
    {
        if (is_null($this->accessVictimsQueryModels)) {
            $this->accessVictimsQueryModels = $this->getAccessControlModels('view victims');
        }
        if (empty($this->accessVictimsQueryModels)) {
            return Auth::user()->profile->victims();
        }

        return Victim::query()->whereIn('victimable_type', $this->accessVictimsQueryModels);
    }

    public function getWitnessesQuery()
    {
        if (is_null($this->accessWitnessesQueryModels)) {
            $this->accessWitnessesQueryModels = $this->getAccessControlModels('view witnesses');
        }
        if (empty($this->accessWitnessesQueryModels)) {
            return Auth::user()->profile->witnesses();
        }

        return Witness::query()->whereIn('witnessable_type', $this->accessWitnessesQueryModels);
    }

    public function getDivisionsQuery()
    {
        if (is_null($this->accessDivisionsQueryModels)) {
            $this->accessDivisionsQueryModels = $this->getAccessControlModels('view divisions');
        }

        abort_if(empty($this->accessDivisionsQueryModels), 403, ' You don not have access to viewing other divisions profile');

        return User::query()->whereIn('profileable_type', $this->accessDivisionsQueryModels)->others();
    }

    public function getComplaintsQuery()
    {
        if (is_null($this->accessComplaintsQueryModels)) {
            $this->accessComplaintsQueryModels = $this->getAccessControlModels('view complaints');
        }
        if (empty($this->accessComplaintsQueryModels)) {
            return Auth::user()->profile->complaints();
        }

        return Complaint::query()->whereIn('complaint_type', $this->accessComplaintsQueryModels);
    }

    public function getComplaintTransferredQuery()
    {
        if (is_null($this->accessComplaintsTransferredQueryModels)) {
            $this->accessComplaintsTransferredQueryModels = $this->getAccessControlModels('view transferred complaints');
        }
        if (empty($this->accessComplaintsTransferredQueryModels)) {
            return Auth::user()->profile->transferred();
        }

        return Complaint::query()->whereIn('complaint_from_type', $this->accessComplaintsTransferredQueryModels);
    }

    public function getReportsQuery()
    {
        if (is_null($this->accessReportsQueryModels)) {
            $this->accessReportsQueryModels = $this->getAccessControlModels('view reports');
        }
        if (empty($this->accessReportsQueryModels)) {
            // Only return profile's reports if the profile has the reports() method
            if (method_exists(Auth::user()->profile, 'reports')) {
                return Auth::user()->profile->reports();
            }

            // Return empty query if profile doesn't have reports relationship
            return Report::query()->whereRaw('1 = 0');
        }

        return Report::query()->whereIn('reportable_type', $this->accessReportsQueryModels);
    }

    public function getHistoriesQuery()
    {
        if (is_null($this->accessHistoriesQueryModels)) {
            $this->accessHistoriesQueryModels = $this->getAccessControlModels('view history');
        }
        if (empty($this->accessHistoriesQueryModels)) {
            return Auth::user()->profile->histories();
        }

        return History::query()->whereIn('historyable_type', $this->accessHistoriesQueryModels);
    }

    // Non-custodial reports query methods
    public function getPreSentenceSupervisionIntakeFormQuery()
    {
        if (is_null($this->accessPreSentenceSupervisionIntakeFormQueryModels)) {
            $this->accessPreSentenceSupervisionIntakeFormQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessPreSentenceSupervisionIntakeFormQueryModels)) {
            return Auth::user()->profile->preSentenceSupervisionIntakeForms();
        }

        return PreSentenceSupervisionIntakeForm::query()->whereIn('reportable_type', $this->accessPreSentenceSupervisionIntakeFormQueryModels);
    }

    public function getPreSentenceFastDeliveryFormQuery()
    {
        if (is_null($this->accessPreSentenceFastDeliveryFormQueryModels)) {
            $this->accessPreSentenceFastDeliveryFormQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessPreSentenceFastDeliveryFormQueryModels)) {
            return Auth::user()->profile->preSentenceFastDeliveryForms();
        }

        return PreSentenceFastDeliveryForm::query()->whereIn('reportable_type', $this->accessPreSentenceFastDeliveryFormQueryModels);
    }

    public function getNonCustodialSentenceProgressReportQuery()
    {
        if (is_null($this->accessNonCustodialSentenceProgressReportQueryModels)) {
            $this->accessNonCustodialSentenceProgressReportQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessNonCustodialSentenceProgressReportQueryModels)) {
            return Auth::user()->profile->nonCustodialSentenceProgressReports();
        }

        return NonCustodialSentenceProgressReport::query()->whereIn('reportable_type', $this->accessNonCustodialSentenceProgressReportQueryModels);
    }

    public function getNonCustodialSentenceBreachFormQuery()
    {
        if (is_null($this->accessNonCustodialSentenceBreachFormQueryModels)) {
            $this->accessNonCustodialSentenceBreachFormQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessNonCustodialSentenceBreachFormQueryModels)) {
            return Auth::user()->profile->nonCustodialSentenceBreachForms();
        }

        return NonCustodialSentenceBreachForm::query()->whereIn('reportable_type', $this->accessNonCustodialSentenceBreachFormQueryModels);
    }

    public function getNonCustodialSentenceCompletionFormQuery()
    {
        if (is_null($this->accessNonCustodialSentenceCompletionFormQueryModels)) {
            $this->accessNonCustodialSentenceCompletionFormQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessNonCustodialSentenceCompletionFormQueryModels)) {
            return Auth::user()->profile->nonCustodialSentenceCompletionForms();
        }

        return NonCustodialSentenceCompletionForm::query()->whereIn('reportable_type', $this->accessNonCustodialSentenceCompletionFormQueryModels);
    }

    public function getSameDayCommunityServiceAssessmentFormQuery()
    {
        if (is_null($this->accessSameDayCommunityServiceAssessmentFormQueryModels)) {
            $this->accessSameDayCommunityServiceAssessmentFormQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessSameDayCommunityServiceAssessmentFormQueryModels)) {
            return Auth::user()->profile->sameDayCommunityServiceAssessmentForms();
        }

        return SameDayCommunityServiceAssessmentForm::query()->whereIn('reportable_type', $this->accessSameDayCommunityServiceAssessmentFormQueryModels);
    }

    public function getConsentFormQuery()
    {
        if (is_null($this->accessConsentFormQueryModels)) {
            $this->accessConsentFormQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessConsentFormQueryModels)) {
            return Auth::user()->profile->consentForms();
        }

        return ConsentForm::query()->whereIn('reportable_type', $this->accessConsentFormQueryModels);
    }

    public function getCaseManagementPlanQuery()
    {
        if (is_null($this->accessCaseManagementPlanQueryModels)) {
            $this->accessCaseManagementPlanQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessCaseManagementPlanQueryModels)) {
            return Auth::user()->profile->caseManagementPlans();
        }

        return CaseManagementPlan::query()->whereIn('reportable_type', $this->accessCaseManagementPlanQueryModels);
    }

    public function getNonCustodialServiceRecordQuery()
    {
        if (is_null($this->accessNonCustodialServiceRecordQueryModels)) {
            $this->accessNonCustodialServiceRecordQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessNonCustodialServiceRecordQueryModels)) {
            return Auth::user()->profile->nonCustodialServiceRecords();
        }

        return NonCustodialServiceRecord::query()->whereIn('reportable_type', $this->accessNonCustodialServiceRecordQueryModels);
    }

    public function getWarningLetterQuery()
    {
        if (is_null($this->accessWarningLetterQueryModels)) {
            $this->accessWarningLetterQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessWarningLetterQueryModels)) {
            return Auth::user()->profile->warningLetters();
        }

        return WarningLetter::query()->whereIn('reportable_type', $this->accessWarningLetterQueryModels);
    }

    public function getFinalWarningOfBreachProceedingQuery()
    {
        if (is_null($this->accessFinalWarningOfBreachProceedingQueryModels)) {
            $this->accessFinalWarningOfBreachProceedingQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessFinalWarningOfBreachProceedingQueryModels)) {
            return Auth::user()->profile->finalWarningOfBreachProceedings();
        }

        return FinalWarningOfBreachProceeding::query()->whereIn('reportable_type', $this->accessFinalWarningOfBreachProceedingQueryModels);
    }

    public function getRestorationInterventionScreeningFormQuery()
    {
        if (is_null($this->accessRestorationInterventionScreeningFormQueryModels)) {
            $this->accessRestorationInterventionScreeningFormQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessRestorationInterventionScreeningFormQueryModels)) {
            return Auth::user()->profile->restorationInterventionScreeningForms();
        }

        return RestorationInterventionScreeningForm::query()->whereIn('reportable_type', $this->accessRestorationInterventionScreeningFormQueryModels);
    }

    public function getFailureToObserveConditionFormQuery()
    {
        if (is_null($this->accessFailureToObserveConditionFormQueryModels)) {
            $this->accessFailureToObserveConditionFormQueryModels = $this->getAccessControlModels('view non custodial report');
        }
        if (empty($this->accessFailureToObserveConditionFormQueryModels)) {
            return Auth::user()->profile->failureToObserveConditionForms();
        }

        return FailureToObserveConditionForm::query()->whereIn('reportable_type', $this->accessFailureToObserveConditionFormQueryModels);
    }

    private function getAccessControlModels(string $permissionName): array
    {
        return Auth::user()->roles->first()?->permissions
            ->where('name', $permissionName)->first()
            ?->getModelsForRole(
                Auth::user()->roles->first()->id
            ) ?? [];
    }

    /**
     * Map a role slug to the corresponding model class names for filtering.
     * Used by the admin navigation to show role-specific data.
     */
    public static function modelsForAdminRoleFilter(string $role): array
    {
        $map = [
            'chief-judge'             => ['App\\Models\\Profiles\\ChiefJudge'],
            'attorney-general'        => ['App\\Models\\Profiles\\AttorneyGeneral'],
            'commissioner'            => ['App\\Models\\Profiles\\Commissioner'],
            'chief-registrar'         => ['App\\Models\\Profiles\\ChiefRegistrar'],
            'police'                  => ['App\\Models\\Profiles\\Police', 'App\\Models\\Profiles\\TacticalDivision'],
            'other-agencies'          => [
                'App\\Models\\Profiles\\Dss',
                'App\\Models\\Profiles\\Efcc',
                'App\\Models\\Profiles\\Ndlea',
                'App\\Models\\Profiles\\Naptip',
                'App\\Models\\Profiles\\CivilDefence',
            ],
            'high-court'              => ['App\\Models\\Profiles\\HighCourt'],
            'high-court-division'     => ['App\\Models\\Profiles\\HighCourtFamilyCourt'],
            'magistrate-court'        => ['App\\Models\\Profiles\\MagistrateCourt'],
            'magistrate-court-division' => ['App\\Models\\Profiles\\MagistrateFamilyCourt'],
            'ccrr'                    => ['App\\Models\\Profiles\\CentralCriminalRecordRegistry'],
            'dpp'                     => ['App\\Models\\Profiles\\Dpp'],
            'custodial'               => ['App\\Models\\Profiles\\Custodial'],
            'non-custodial'           => ['App\\Models\\Profiles\\NonCustodial'],
            'pod'                     => ['App\\Models\\Profiles\\PlaceOfDetention'],
        ];

        return $map[$role] ?? [];
    }
}
