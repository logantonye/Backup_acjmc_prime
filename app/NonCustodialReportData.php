<?php

namespace App;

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

readonly class NonCustodialReportData
{
    /**
     * Get all non-custodial report forms mapped with their NC codes and labels
     */
    public static function getReportMapping(): array
    {
        return [
            'NC/2' => [
                'model' => PreSentenceSupervisionIntakeForm::class,
                'label' => 'Pre-Sentence /Supervision Intake Form',
                'code' => 'NC/1A',
            ],
            'NC/3' => [
                'model' => PreSentenceFastDeliveryForm::class,
                'label' => 'Pre-Sentence (Fast Delivery)',
                'code' => 'NC/1B',
            ],
            'NC/4' => [
                'model' => NonCustodialSentenceProgressReport::class,
                'label' => 'Non-Custodial Sentence Progress Report',
                'code' => 'NC/1C',
            ],
            'NC/5' => [
                'model' => NonCustodialSentenceBreachForm::class,
                'label' => 'Non-Custodial Sentence Breach Form',
                'code' => 'NC/1D',
            ],
            'NC/6' => [
                'model' => NonCustodialSentenceCompletionForm::class,
                'label' => 'Non-Custodial Sentence Completion Form',
                'code' => 'NC/1E',
            ],
            'NC/7' => [
                'model' => SameDayCommunityServiceAssessmentForm::class,
                'label' => 'Same Day Community Service Assessment Form',
                'code' => 'NC/2C',
            ],
            'NC/8' => [
                'model' => ConsentForm::class,
                'label' => 'Consent Form',
                'code' => 'NC/2D',
            ],
            'NC/9' => [
                'model' => CaseManagementPlan::class,
                'label' => 'Case Management Plan (NCS)',
                'code' => 'NC/8',
            ],
            'NC/10' => [
                'model' => NonCustodialServiceRecord::class,
                'label' => 'Non-Custodial Service Record',
                'code' => 'NC/9',
            ],
            'NC/11' => [
                'model' => WarningLetter::class,
                'label' => 'Warning Letter',
                'code' => 'NC/10',
            ],
            'NC/12' => [
                'model' => FinalWarningOfBreachProceeding::class,
                'label' => 'Final Warning of Breach Proceeding',
                'code' => 'NC/11',
            ],
            'NC/13' => [
                'model' => RestorationInterventionScreeningForm::class,
                'label' => 'Restoration Intervention Screening Form',
                'code' => 'NC/12',
            ],
            'NC/14' => [
                'model' => FailureToObserveConditionForm::class,
                'label' => 'Failure to Observe Condition Form',
                'code' => 'NC/13',
            ],
        ];
    }

    /**
     * Get report form by NC code
     */
    public static function getReportByCode(string $code): ?array
    {
        return self::getReportMapping()[$code] ?? null;
    }

    /**
     * Get all NC codes
     */
    public static function getAllCodes(): array
    {
        return array_keys(self::getReportMapping());
    }

    /**
     * Get all report models
     */
    public static function getAllModels(): array
    {
        return array_column(self::getReportMapping(), 'model');
    }

    /**
     * Get all report labels
     */
    public static function getAllLabels(): array
    {
        return array_column(self::getReportMapping(), 'label');
    }

    /**
     * Get model class by NC code
     */
    public static function getModelByCode(string $code): ?string
    {
        $report = self::getReportByCode($code);

        return $report['model'] ?? null;
    }

    /**
     * Get label by NC code
     */
    public static function getLabelByCode(string $code): ?string
    {
        $report = self::getReportByCode($code);

        return $report['label'] ?? null;
    }

    /**
     * Get NC code by model class
     */
    public static function getCodeByModel(string $modelClass): ?string
    {
        foreach (self::getReportMapping() as $code => $data) {
            if ($data['model'] === $modelClass) {
                return $code;
            }
        }

        return null;
    }
}
