<?php

namespace App\Livewire\App;

use App\CaseCategory;
use App\ComplaintStatus;
use App\Concerns\AccessControl;
use App\ConvictCategory;
use App\CourtCaseCategory;
use App\InmateCategory;
use App\NonCustodialConvictCategoryEnum;
use App\NonCustodialConvictStatus;
use App\SuspectStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Dashboard extends Component
{
    use AccessControl;

    public $statsData = [];

    private $colors = [
        'red',
        'orange',
        'blue',
        'green',
        'yellow',
    ];

    public function mount()
    {
        if (Auth::user()->roles->first()->name == 'pod') {
            $this->redirect(route('pod-reports'), navigate: true);

            return;
        }
        if (Auth::user()->can('view complaints')) {
            $this->statsData = array_merge($this->statsData, [
<<<<<<< HEAD
                'total_complaints' => $this->getComplaintsQuery()->count(),
=======
>>>>>>> main
                'open_complaints' => $this->getComplaintsQuery()->whereIn('complaint_status_id', [
                    ComplaintStatus::UNDER_INVESTIGATION->value,
                    ComplaintStatus::CONCLUDED_INVESTIGATION->value,
                ])->count(),
                'closed_complaints' => $this->getComplaintsQuery()->where('complaint_status_id', ComplaintStatus::CLOSED->value)->count(),
                'charged_to_court' => $this->getComplaintsQuery()->where('complaint_status_id', ComplaintStatus::CHARGED_TO_COURT->value)->count(),
            ]);
        }
        if (Auth::user()->can('view suspects')) {
            $this->statsData['total_suspects'] = $this->getSuspectsQuery()->count();
            $this->statsData['suspects_detained'] = $this->getSuspectsQuery()->where('suspect_status_id', SuspectStatus::IN_DETENTION->value)->count();
            $this->statsData['arrests_with_warrant'] = $this->getSuspectsQuery()->where('arrest_warrant', true)->count();
            $this->statsData['arrests_without_warrant'] = $this->getSuspectsQuery()->where('arrest_warrant', false)->count();
        }
        if (Auth::user()->can('view divisions')) {
            $this->statsData['divisions_data'] = collect($this->getAccessControlModels('view divisions'))
<<<<<<< HEAD
                ->filter(function ($profileable) {
                    // Exclude CentralCriminalRecordRegistry as it has its own dedicated card
                    return $profileable !== 'App\\Models\\Profiles\\CentralCriminalRecordRegistry';
                })
=======
>>>>>>> main
                ->map(function ($profileable) {
                    $data = [];
                    $data['value'] = $profileable::count();
                    $data['model'] = $profileable;
                    $data['color'] = $this->colors[random_int(0, 4)];
<<<<<<< HEAD
                    $baseTitle = split_by_capitals(Str::of($profileable)->explode('\\')->last());
                    // Custom display names
                    $data['title'] = match ($baseTitle) {
                        'Police' => Str::plural('Police Division', $data['value']),
                        'Tactical Division' => Str::plural('Tactical Teams', $data['value']),
                        default => Str::plural($baseTitle, $data['value']),
                    };
=======
                    $data['title'] = Str::plural(split_by_capitals(Str::of($profileable)->explode('\\')->last()), $data['value']);
>>>>>>> main

                    return $data;
                })->toArray();
        }
        if (Auth::user()->can('view transferred complaints')) {
            $this->statsData['transferred_complaints'] = $this->getComplaintTransferredQuery()->whereNotNull('complaint_from_id')->count();
        }
        if (Auth::user()->can('view cases')) {
            $this->statsData['criminal_cases'] = $this->getCasesQuery()->where('case_category_id', CaseCategory::CRIMINAL_CASE->value)->count();
            $this->statsData['private_complaints'] = $this->getCasesQuery()->where('case_category_id', CaseCategory::PRIVATE_COMPLAINTS->value)->count();
            $this->statsData['remand_applications'] = $this->getCasesQuery()->where('case_category_id', CaseCategory::REMAND_APPLICATION->value)->count();
            $this->statsData['old_dpp_cases'] = $this->getCasesQuery()->where('case_category_id', CaseCategory::OLD_DPP_CASE->value)->count();
        }

        if (Auth::user()->can('view court cases')) {
            $this->statsData['criminal_cases'] = $this->getCourtCasesQuery()->where('court_case_category_id', CourtCaseCategory::CRIMINAL_CASE->value)->count();
            $this->statsData['appeals'] = $this->getCourtCasesQuery()->where('court_case_category_id', CourtCaseCategory::APPEAL->value)->count();
            $this->statsData['bail_applications'] = $this->getCourtCasesQuery()->where('court_case_category_id', CourtCaseCategory::BAIL_APPLICATION->value)->count();
        }

        if (Auth::user()->can('view inmates')) {
            $this->statsData['inmates_convicted'] = $this->getInmatesQuery()->where('inmate_category_id', InmateCategory::CONVICTED->value)->count();
            $this->statsData['inmates_awaiting_trial'] = $this->getInmatesQuery()->where('inmate_category_id', InmateCategory::AWAITING_TRIAL->value)->count();
            $this->statsData['inmates_remand_applications'] = $this->getInmatesQuery()->where('inmate_category_id', InmateCategory::REMAND_APPLICATION->value)->count();
        }

        if (Auth::user()->can('view convicts')) {
            $this->statsData['convicts'] = $this->getConvictsQuery()->where('category_id', ConvictCategory::CONVICT->value)->count();
            $this->statsData['sex_offenders'] = $this->getConvictsQuery()->where('category_id', ConvictCategory::SEX_OFFENDER->value)->count();
            $this->statsData['juveniles'] = $this->getConvictsQuery()->where('category_id', ConvictCategory::JUVENILE->value)->count();
        }

        if (Auth::user()->can('view non custodial convicts')) {
            $this->statsData['non_custodial_convicts_community_service'] = $this->getNonCustodialConvictsQuery()->where('convict_category_id', NonCustodialConvictCategoryEnum::COMMUNITY_SERVICE->value)->count();
            $this->statsData['non_custodial_convicts_parole'] = $this->getNonCustodialConvictsQuery()->where('convict_category_id', NonCustodialConvictCategoryEnum::PAROLE->value)->count();
            $this->statsData['non_custodial_convicts_probation'] = $this->getNonCustodialConvictsQuery()->where('convict_category_id', NonCustodialConvictCategoryEnum::PROBATION->value)->count();
            $this->statsData['non_custodial_convicts_restorative_justice'] = $this->getNonCustodialConvictsQuery()->where('convict_category_id', NonCustodialConvictCategoryEnum::RESTORATIVE_JUSTICE->value)->count();
            $this->statsData['non_custodial_convicts_converted_sentence'] = $this->getNonCustodialConvictsQuery()->where('convict_status_id', NonCustodialConvictStatus::CONVERTED_SENTENCE->value)->count();
        }

        if (Auth::user()->can('send case file') || Auth::user()->can('forward case file') || Auth::user()->can('receive case file')) {
            $this->statsData['dpp_case_files'] = Auth::user()->profile->caseFiles()->count();
        }

        if (Auth::user()->can('send legal advice')) {
            $this->statsData['legal_advice'] = Auth::user()->profile->legalAdvices()->notOld()->count();
            $this->statsData['information_filed'] = Auth::user()->profile->informationFiles()->count();
            if (Auth::user()->can('send dpp legal advice')) {
                $this->statsData['legal_advice'] = $this->statsData['legal_advice'] + Auth::user()->profile->dppLegalAdvices()->count();
                $this->statsData['information_filed'] = $this->statsData['information_filed'] + Auth::user()->profile->dppInformationFiles()->count();
            }
        }

        if (Auth::user()->can('create old case file') || Auth::user()->can('view old case files')) {
            $this->statsData['old_cases'] = $this->getOldCasesQuery()->count();
        }

        if (Auth::user()->can('view case file')) {
            $this->statsData['dpp_case_files'] = $this->getCaseFilesQuery()->count();
        }

        if (Auth::user()->can('view legal advice')) {
            $this->statsData['legal_advice'] = $this->getLegalAdvicesQuery()->count();
            $this->statsData['information_filed'] = $this->getInformationFiledQuery()->count();
            if (Auth::user()->can('view dpp legal advice')) {
                $this->statsData['legal_advice'] = $this->statsData['legal_advice'] + $this->getDppLegalAdvicesQuery()->count();
                $this->statsData['information_filed'] = $this->statsData['information_filed'] + $this->getDppInformationFiledQuery()->count();
            }
        }

        if (Auth::user()->can('manage blog')) {
            $this->statsData['total_blog_posts'] = \App\Models\BlogPost::count();
            $this->statsData['published_blog_posts'] = \App\Models\BlogPost::where('published', true)->count();
            $this->statsData['draft_blog_posts'] = \App\Models\BlogPost::where('published', false)->count();
        }
<<<<<<< HEAD

        if (Auth::user()->roles->first()->name === 'commissioner') {
            $this->statsData['commissioner_reports'] = \App\Models\Report::count();
            $this->statsData['commissioner_ccrr'] = \App\Models\Convict::count();
            $this->statsData['commissioner_dpp_cases'] = \App\Models\DppCaseFile::count();
            $this->statsData['commissioner_legal_advices'] = \App\Models\DppLegalAdvice::count();
            $this->statsData['commissioner_information_filed'] = \App\Models\DppInformationFiled::count();
        }
=======
>>>>>>> main
    }

    #[Computed]
    public function reports()
    {
        return $this->getReportsQuery()->with(['type'])
            ->latest()
            ->limit(5)
            ->get();
    }

    #[Computed()]
    public function suspects()
    {
        return $this->getSuspectsQuery()->with(['status'])
            ->latest()
            ->limit(5)
            ->get();
    }

    #[Computed()]
    public function inmates()
    {
        return $this->getInmatesQuery()->with(['status'])
            ->latest()
            ->limit(5)
            ->get();
    }

    #[Computed]
    public function complaints()
    {
        return $this->getComplaintsQuery()->with(['status'])
            ->latest()
            ->limit(5)
            ->get();
    }

    #[Computed()]
    public function returns()
    {
        return $this->getReturnsQuery()->with(['type'])
            ->latest()
            ->limit(5)
            ->get();
    }

    #[Computed()]
    public function non_custodial_convicts()
    {
        return $this->getNonCustodialConvictsQuery()->with(['status'])
            ->latest()
            ->limit(5)
            ->get();
    }

    #[Computed()]
    public function convicts()
    {
        return $this->getConvictsQuery()->with(['status'])
            ->latest()
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.app.dashboard');
    }
}
