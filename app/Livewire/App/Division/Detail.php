<?php

namespace App\Livewire\App\Division;

use App\Concerns\AccessControl;
<<<<<<< HEAD
use App\Models\User;
=======
>>>>>>> main
use Livewire\Attributes\Computed;
use Livewire\Component;

class Detail extends Component
{
    use AccessControl;

    public $division;

    public function mount(int $id)
    {
        $this->authorize('view divisions');
<<<<<<< HEAD

        // Get allowed profile types for viewing divisions
        $allowedTypes = $this->getAccessControlModels('view divisions');
        abort_if(empty($allowedTypes), 403, 'You do not have access to viewing divisions.');

        // Find the division by ID and ensure it's of an allowed type
        $this->division = User::query()
            ->whereIn('profileable_type', $allowedTypes)
            ->with(['profile.user'])
=======
        $this->division = $this->getDivisionsQuery()
            ->with(['profile'])
>>>>>>> main
            ->findOrFail($id);
    }

    #[Computed]
    public function profileStats()
    {
        $stats = [];

        // Count complaints
        if (method_exists($this->division->profile, 'complaints')) {
            $stats['complaints_count'] = $this->division->profile->complaints()->count();
        }

        // Count reports
        if (method_exists($this->division->profile, 'reports')) {
<<<<<<< HEAD
            // Count reports created BY this division (reports they sent to others)
=======
>>>>>>> main
            $stats['reports_count'] = $this->division->profile->reports()->count();
        }

        // Count suspects
        if (method_exists($this->division->profile, 'suspects')) {
            $stats['suspects_count'] = $this->division->profile->suspects()->count();
        }

<<<<<<< HEAD
        // Count criminal cases
=======
        // Count magistrate cases
>>>>>>> main
        if (method_exists($this->division->profile, 'cases')) {
            $stats['cases_count'] = $this->division->profile->cases()->count();
        }

<<<<<<< HEAD
        // Count private complaints
        if (method_exists($this->division->profile, 'cases')) {
            $stats['private_complaints_count'] = $this->division->profile->cases()
                ->where('case_category_id', \App\CaseCategory::PRIVATE_COMPLAINTS->value)
                ->count();
        }

        // Count continued detention applications
        if (method_exists($this->division->profile, 'cases')) {
            $stats['continued_detention_count'] = $this->division->profile->cases()
                ->where('case_category_id', \App\CaseCategory::CONTINUED_DETENTION->value)
                ->count();
        }

=======
>>>>>>> main
        // Count high court cases
        if (method_exists($this->division->profile, 'courtCases')) {
            $stats['court_cases_count'] = $this->division->profile->courtCases()->count();
        }

<<<<<<< HEAD
        // Count bail applications (court cases with bail status)
        if (method_exists($this->division->profile, 'courtCases')) {
            $stats['bail_applications_count'] = $this->division->profile->courtCases()
                ->whereNotNull('bail_status_id')
                ->count();
        }

        // Count convicts
        if (method_exists($this->division->profile, 'convicts')) {
            $stats['convicts_count'] = $this->division->profile->convicts()->count();
            // Count sex offenders and juveniles specifically
            $stats['sex_offenders_count'] = $this->division->profile->convicts()
                ->where('category_id', \App\ConvictCategory::SEX_OFFENDER->value)
                ->count();
            $stats['juveniles_count'] = $this->division->profile->convicts()
                ->where('category_id', \App\ConvictCategory::JUVENILE->value)
                ->count();
=======
        // Count convicts
        if (method_exists($this->division->profile, 'convicts')) {
            $stats['convicts_count'] = $this->division->profile->convicts()->count();
        }

        // Count parties
        if (method_exists($this->division->profile, 'parties')) {
            $stats['parties_count'] = $this->division->profile->parties()->count();
>>>>>>> main
        }

        // Count inmates
        if (method_exists($this->division->profile, 'inmates')) {
            $stats['inmates_count'] = $this->division->profile->inmates()->count();
        }

        // Count returns
        if (method_exists($this->division->profile, 'returns')) {
            $stats['returns_count'] = $this->division->profile->returns()->count();
        }

<<<<<<< HEAD
        // Count remand applications
        if (method_exists($this->division->profile, 'caseFiles')) {
            $stats['case_files_count'] = $this->division->profile->caseFiles()
                ->where('category', \App\Enums\CaseFileCategory::RemandApplicationCases->value)
                ->count();
        }

        // Count sent DPP case files (all categories)
        if (method_exists($this->division->profile, 'caseFiles')) {
            $stats['sent_dpp_case_files_count'] = $this->division->profile->caseFiles()
                ->whereNotNull('sent_at')->count();
        }

        // Count received legal advices
=======
        // Count case files
        if (method_exists($this->division->profile, 'caseFiles')) {
            $stats['case_files_count'] = $this->division->profile->caseFiles()->count();
        }

        // Count legal advices
>>>>>>> main
        if (method_exists($this->division->profile, 'legalAdvices')) {
            $stats['legal_advices_count'] = $this->division->profile->legalAdvices()->count();
        }

        // Count DPP case files
        if (method_exists($this->division->profile, 'dppCaseFiles')) {
            $stats['dpp_case_files_count'] = $this->division->profile->dppCaseFiles()->count();
        }

        // Count DPP legal advices
        if (method_exists($this->division->profile, 'dppLegalAdvices')) {
            $stats['dpp_legal_advices_count'] = $this->division->profile->dppLegalAdvices()->count();
        }

        // Count information filed
        if (method_exists($this->division->profile, 'informationFiles')) {
            $stats['information_filed_count'] = $this->division->profile->informationFiles()->count();
        }

<<<<<<< HEAD
        // Count DPP information filed (for this division)
=======
        // Count DPP information filed
>>>>>>> main
        if (method_exists($this->division->profile, 'dppInformationFiles')) {
            $stats['dpp_information_filed_count'] = $this->division->profile->dppInformationFiles()->count();
        }

        // Count POD reports
        if (method_exists($this->division->profile, 'podReports')) {
            $stats['pod_reports_count'] = $this->division->profile->podReports()->count();
        }

<<<<<<< HEAD
        // Count old DPP cases (from case files with OLD_DPP_CASE category)
        if (method_exists($this->division->profile, 'caseFiles')) {
            $stats['old_cases_count'] = $this->division->profile->caseFiles()
                ->where('category', \App\Enums\CaseFileCategory::OldDppCases->value)
                ->whereNotNull('sent_at')
                ->count();
=======
        // Count old DPP cases
        if (method_exists($this->division->profile, 'oldCases')) {
            $stats['old_cases_count'] = $this->division->profile->oldCases()->count();
>>>>>>> main
        }

        // Count non-custodial convicts
        if (method_exists($this->division->profile, 'convicts')) {
            // Check if this is NonCustodial profile by checking the profileable_type
            if ($this->division->profileable_type === 'App\\Models\\NonCustodial') {
                $stats['non_custodial_convicts_count'] = $this->division->profile->convicts()->count();
            }
        }

        return $stats;
    }

    public function render()
    {
        return view('livewire.app.division.detail');
    }
}
