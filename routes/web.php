<?php

use App\Http\Controllers\Api\OffenceController;
use App\Http\Controllers\Api\OfficerController;
use App\Http\Controllers\Pdf\CaseController;
use App\Http\Controllers\Pdf\ComplaintController;
use App\Http\Controllers\Pdf\ConvictController;
use App\Http\Controllers\Pdf\CourtCaseController;
use App\Http\Controllers\Pdf\InmateController;
use App\Http\Controllers\Pdf\NonCustodialConvictController;
use App\Http\Controllers\Pdf\PartyController;
use App\Http\Controllers\Pdf\ReportController;
use App\Http\Controllers\Pdf\ReturnController;
use App\Http\Controllers\Pdf\SuspectController;
use App\Livewire\About;
use App\Livewire\App\Blog\BlogPosts;
use App\Livewire\App\Blog\Create as BlogCreate;
use App\Livewire\App\Blog\Edit as BlogEdit;
<<<<<<< HEAD
use App\Livewire\App\CourtCases\Create as CaseCreate;
use App\Livewire\App\CourtCases\Detail as CaseDetail;
use App\Livewire\App\CaseFiles;
use App\Livewire\App\CaseFiles\Detail as CaseFilesDetail;
use App\Livewire\App\CourtCaseFiles;
use App\Livewire\App\CourtCases;
=======
use App\Livewire\App\Case\Create as CaseCreate;
use App\Livewire\App\Case\Detail as CaseDetail;
use App\Livewire\App\CaseFiles;
use App\Livewire\App\CaseFiles\Detail as CaseFilesDetail;
>>>>>>> main
use App\Livewire\App\Cases;
use App\Livewire\App\Complaints;
use App\Livewire\App\Complaints\Closed;
use App\Livewire\App\Complaints\Court;
use App\Livewire\App\Complaints\Create;
use App\Livewire\App\Complaints\Detail as ComplaintsDetail;
use App\Livewire\App\Complaints\Opened;
use App\Livewire\App\Contacts\Contacts as ContactsManager;
use App\Livewire\App\Convicts;
use App\Livewire\App\Convicts\Detail as ConvictsDetail;
use App\Livewire\App\ConvictsReport;
<<<<<<< HEAD
=======
use App\Livewire\App\CourtCases;
>>>>>>> main
use App\Livewire\App\CourtCases\Create as CourtCasesCreate;
use App\Livewire\App\CourtCases\Detail as CourtCasesDetail;
use App\Livewire\App\Dashboard;
use App\Livewire\App\Division\Detail as DivisionDetail;
use App\Livewire\App\Divisions;
use App\Livewire\App\DppCaseFiles;
use App\Livewire\App\DppCaseFiles\Detail as DppCaseFilesDetail;
use App\Livewire\App\DppInformationFiled\Detail as DppInformationFiledDetail;
use App\Livewire\App\DppLegalAdvices\Detail as DppLegalAdvicesDetail;
use App\Livewire\App\History;
use App\Livewire\App\Incidents\Incidents as IncidentsManager;
use App\Livewire\App\InformationFiled;
use App\Livewire\App\InformationFiled\Detail as InformationFiledDetail;
use App\Livewire\App\Inmates;
use App\Livewire\App\Inmates\Detail as InmatesDetail;
use App\Livewire\App\InmatesReport;
use App\Livewire\App\LegalAdvices;
use App\Livewire\App\LegalAdvices\Detail as LegalAdvicesDetail;
use App\Livewire\App\Messages;
use App\Livewire\App\NonCustodialConvicts;
use App\Livewire\App\NonCustodialConvicts\Detail as NonCustodialConvictsDetail;
use App\Livewire\App\NonCustodialConvictsReport;
use App\Livewire\App\NonCustodialReports\CaseManagementPlan\Detail as CaseManagementPlanDetail;
use App\Livewire\App\NonCustodialReports\CaseManagementPlan\ListPage as CaseManagementPlanListPage;
use App\Livewire\App\NonCustodialReports\ConsentForm\Detail as ConsentFormDetail;
use App\Livewire\App\NonCustodialReports\ConsentForm\ListPage as ConsentFormListPage;
use App\Livewire\App\NonCustodialReports\FailureToObserveConditionForm\Detail as FailureToObserveConditionFormDetail;
use App\Livewire\App\NonCustodialReports\FailureToObserveConditionForm\ListPage as FailureToObserveConditionFormListPage;
use App\Livewire\App\NonCustodialReports\FinalWarningOfBreachProceeding\Detail as FinalWarningOfBreachProceedingDetail;
use App\Livewire\App\NonCustodialReports\FinalWarningOfBreachProceeding\ListPage as FinalWarningOfBreachProceedingListPage;
use App\Livewire\App\NonCustodialReports\NonCustodialSentenceBreachForm\Detail as NonCustodialSentenceBreachFormDetail;
use App\Livewire\App\NonCustodialReports\NonCustodialSentenceBreachForm\ListPage as NonCustodialSentenceBreachFormListPage;
use App\Livewire\App\NonCustodialReports\NonCustodialSentenceCompletionForm\Detail as NonCustodialSentenceCompletionFormDetail;
use App\Livewire\App\NonCustodialReports\NonCustodialSentenceCompletionForm\ListPage as NonCustodialSentenceCompletionFormListPage;
use App\Livewire\App\NonCustodialReports\NonCustodialSentenceProgressReport\Detail as NonCustodialSentenceProgressReportDetail;
use App\Livewire\App\NonCustodialReports\NonCustodialSentenceProgressReport\ListPage as NonCustodialSentenceProgressReportListPage;
use App\Livewire\App\NonCustodialReports\NonCustodialServiceRecord\Detail as NonCustodialServiceRecordDetail;
use App\Livewire\App\NonCustodialReports\NonCustodialServiceRecord\ListPage as NonCustodialServiceRecordListPage;
use App\Livewire\App\NonCustodialReports\PreSentenceFastDeliveryForm\Detail as PreSentenceFastDeliveryFormDetail;
use App\Livewire\App\NonCustodialReports\PreSentenceFastDeliveryForm\ListPage as PreSentenceFastDeliveryFormListPage;
use App\Livewire\App\NonCustodialReports\PreSentenceSupervisionIntakeForm\Detail as PreSentenceSupervisionIntakeFormDetail;
use App\Livewire\App\NonCustodialReports\PreSentenceSupervisionIntakeForm\ListPage as PreSentenceSupervisionIntakeFormListPage;
use App\Livewire\App\NonCustodialReports\RestorationInterventionScreeningForm\Detail as RestorationInterventionScreeningFormDetail;
use App\Livewire\App\NonCustodialReports\RestorationInterventionScreeningForm\ListPage as RestorationInterventionScreeningFormListPage;
use App\Livewire\App\NonCustodialReports\SameDayCommunityServiceAssessmentForm\Detail as SameDayCommunityServiceAssessmentFormDetail;
use App\Livewire\App\NonCustodialReports\SameDayCommunityServiceAssessmentForm\ListPage as SameDayCommunityServiceAssessmentFormListPage;
use App\Livewire\App\NonCustodialReports\WarningLetter\Detail as WarningLetterDetail;
use App\Livewire\App\NonCustodialReports\WarningLetter\ListPage as WarningLetterListPage;
use App\Livewire\App\OldCases;
use App\Livewire\App\OtherHistory;
use App\Livewire\App\Parties;
use App\Livewire\App\Parties\Detail as PartiesDetail;
use App\Livewire\App\PodReports;
use App\Livewire\App\PodReports\Detail as PodReportsDetail;
use App\Livewire\App\Profile;
use App\Livewire\App\Reports;
use App\Livewire\App\Reports\Detail as ReportsDetail;
use App\Livewire\App\ReportsReport;
use App\Livewire\App\Returns;
use App\Livewire\App\Returns\Detail as ReturnsDetail;
use App\Livewire\App\ReturnsReport;
use App\Livewire\App\Suspects;
use App\Livewire\App\Suspects\Detail;
use App\Livewire\App\Suspects\Detention;
use App\Livewire\App\Suspects\WithoutWarrant;
use App\Livewire\App\Suspects\WithWarrant;
use App\Livewire\App\TransferredCases;
use App\Livewire\App\Users;
use App\Livewire\Blog;
use App\Livewire\BlogPost;
use App\Livewire\Contact;
use App\Livewire\DppInformationFiled;
use App\Livewire\DppLegalAdvices;
use App\Livewire\Login;
use App\Livewire\Members;
use App\Livewire\Practices;
use App\Livewire\Report;
use App\Livewire\Welcome;
use Illuminate\Support\Facades\Route;

Route::get('/', Welcome::class)->name('welcome');
Route::get('about', About::class)->name('about');
Route::get('contact', Contact::class)->name('contact');
Route::get('practices', Practices::class)->name('practices');
Route::get('report', Report::class)->name('report');
Route::get('members', Members::class)->name('members');
Route::get('blog', Blog::class)->name('blog');
Route::get('blog/{slug}', BlogPost::class)->name('blog.post');
Route::get('login', Login::class)
    ->middleware(['guest:web'])
    ->name('login');

Route::prefix('api')->middleware('auth:web')->group(function () {
    Route::get('offences', OffenceController::class)->name('api.offences');
    Route::get('officers', OfficerController::class)->name('api.officers');
});

Route::middleware('auth:web')->prefix('user')->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::get('messages', Messages::class)->name('messages');
    Route::get('contacts', ContactsManager::class)->name('contacts.manage');
    Route::get('incidents', IncidentsManager::class)->name('incidents.manage');
    Route::get('complaints', Complaints::class)->name('complaints');
    Route::get('transferred', TransferredCases::class)->name('transferred');
    Route::get('suspects', Suspects::class)->name('suspects');
    Route::get('reports', Reports::class)->name('reports');
    Route::get('history', History::class)->name('history');
    Route::get('other-history', OtherHistory::class)->name('other-history');
    Route::get('profile', Profile::class)->name('profile');
    Route::get('divisions', Divisions::class)->name('divisions');
    Route::get('cases', Cases::class)->name('cases');
    Route::get('court-cases', CourtCases::class)->name('cases.court');
    Route::get('returns', Returns::class)->name('returns');
    Route::get('convicts', Convicts::class)->name('convicts');
    Route::get('parties', Parties::class)->name('parties');
    Route::get('inmates', Inmates::class)->name('inmates');
    Route::get('legal-advice/{type}', LegalAdvices::class)->name('legal-advice');
    Route::get('case-files/{type}', CaseFiles::class)->name('case-files');
    Route::get('information-filed', InformationFiled::class)->name('information-filed');
    Route::get('dpp-legal-advices/{type}', DppLegalAdvices::class)->name('dpp-legal-advice');
    Route::get('dpp-information-filed', DppInformationFiled::class)->name('dpp-information-filed');
    Route::get('non-custodial-convicts', NonCustodialConvicts::class)->name('non-custodial-convicts');
    Route::get('old-dpp-cases', OldCases::class)->name('old-cases');
    Route::get('pod-reports', PodReports::class)->name('pod-reports');
    Route::get('dpp-case-files/{type}', DppCaseFiles::class)->name('dpp-case-files');
    Route::get('users', Users::class)->name('users');
    Route::get('blog', BlogPosts::class)->name('app.blog.posts');
    Route::get('blog/create', BlogCreate::class)->name('app.blog.create');
    Route::get('blog/edit/{id}', BlogEdit::class)->name('app.blog.edit');
    Route::get('non-custodial-reports/pre-sentence-supervision-intake-form', PreSentenceSupervisionIntakeFormListPage::class)->name('non-custodial-reports.pre-sentence-supervision-intake-form.list');
    Route::get('non-custodial-reports/pre-sentence-fast-delivery-form', PreSentenceFastDeliveryFormListPage::class)->name('non-custodial-reports.pre-sentence-fast-delivery-form.list');
    Route::get('non-custodial-reports/non-custodial-sentence-progress-report', NonCustodialSentenceProgressReportListPage::class)->name('non-custodial-reports.non-custodial-sentence-progress-report.list');
    Route::get('non-custodial-reports/non-custodial-sentence-breach-form', NonCustodialSentenceBreachFormListPage::class)->name('non-custodial-reports.non-custodial-sentence-breach-form.list');
    Route::get('non-custodial-reports/non-custodial-sentence-completion-form', NonCustodialSentenceCompletionFormListPage::class)->name('non-custodial-reports.non-custodial-sentence-completion-form.list');
    Route::get('non-custodial-reports/same-day-community-service-assessment-form', SameDayCommunityServiceAssessmentFormListPage::class)->name('non-custodial-reports.same-day-community-service-assessment-form.list');
    Route::get('non-custodial-reports/consent-form', ConsentFormListPage::class)->name('non-custodial-reports.consent-form.list');
    Route::get('non-custodial-reports/case-management-plan', CaseManagementPlanListPage::class)->name('non-custodial-reports.case-management-plan.list');
    Route::get('non-custodial-reports/non-custodial-service-record', NonCustodialServiceRecordListPage::class)->name('non-custodial-reports.non-custodial-service-record.list');
    Route::get('non-custodial-reports/warning-letter', WarningLetterListPage::class)->name('non-custodial-reports.warning-letter.list');
    Route::get('non-custodial-reports/final-warning-of-breach-proceeding', FinalWarningOfBreachProceedingListPage::class)->name('non-custodial-reports.final-warning-of-breach-proceeding.list');
    Route::get('non-custodial-reports/restoration-intervention-screening-form', RestorationInterventionScreeningFormListPage::class)->name('non-custodial-reports.restoration-intervention-screening-form.list');
    Route::get('non-custodial-reports/failure-to-observe-condition-form', FailureToObserveConditionFormListPage::class)->name('non-custodial-reports.failure-to-observe-condition-form.list');
    Route::prefix('divisions')->group(function () {
        Route::get('detail/{id}', DivisionDetail::class)->name('divisions.detail');
    });
    Route::prefix('complaints')->group(function () {
        Route::get('create', Create::class)->name('complaints.create');
        Route::get('opened', Opened::class)->name('complaints.opened');
        Route::get('closed', Closed::class)->name('complaints.closed');
        Route::get('court', Court::class)->name('complaints.court');
        Route::get('details/{id}', ComplaintsDetail::class)->name('complaints.detail');
        Route::get('pdf/{id}', ComplaintController::class)->name('complaint.pdf');
    });
    Route::prefix('suspects')->group(function () {
        Route::get('details/{id}', Detail::class)->name('suspects.detail');
        Route::get('pdf/{id}', SuspectController::class)->name('suspect.pdf');
        Route::get('with-warrant', WithWarrant::class)->name('suspects.with-warrant');
        Route::get('without-warrant', WithoutWarrant::class)->name('suspects.without-warrant');
        Route::get('in-detention', Detention::class)->name('suspects.detention');
    });
    Route::prefix('reports')->group(function () {
        Route::get('generate', \App\Livewire\App\Admin\GenerateReport::class)->name('admin.reports.generate');
        Route::get('detail/{id}', ReportsDetail::class)->name('reports.detail');
        Route::get('pdf/{id}', ReportController::class)->name('report.pdf');
        Route::get('report', ReportsReport::class)->name('reports.report');
    });
    Route::prefix('cases')->group(function () {
        Route::get('create', CaseCreate::class)->name('cases.create');
        Route::get('details/{id}', CaseDetail::class)->name('case.detail');
        Route::get('pdf/{id}', CaseController::class)->name('case.pdf');
    });
    Route::prefix('court-cases')->group(function () {
        Route::get('create', CourtCasesCreate::class)->name('cases.court.create');
        Route::get('details/{id}', CourtCasesDetail::class)->name('case.court.detail');
        Route::get('pdf/{id}', CourtCaseController::class)->name('case.court.pdf');
    });
    Route::prefix('convicts')->group(function () {
        Route::get('details/{id}', ConvictsDetail::class)->name('convicts.detail');
        Route::get('pdf/{id}', ConvictController::class)->name('convict.pdf');
        Route::get('report', ConvictsReport::class)->name('convicts.report');
    });
    Route::prefix('parties')->group(function () {
        Route::get('details/{id}', PartiesDetail::class)->name('parties.detail');
        Route::get('pdf/{id}', PartyController::class)->name('party.pdf');
    });
    Route::prefix('inmates')->group(function () {
        Route::get('details/{id}', InmatesDetail::class)->name('inmates.detail');
        Route::get('pdf/{id}', InmateController::class)->name('inmate.pdf');
        Route::get('report', InmatesReport::class)->name('inmates.report');
    });
    Route::prefix('returns')->group(function () {
        Route::get('details/{id}', ReturnsDetail::class)->name('returns.detail');
        Route::get('pdf/{id}', ReturnController::class)->name('return.pdf');
        Route::get('report', ReturnsReport::class)->name('returns.report');
    });
    Route::prefix('non-custodial-convicts')->group(function () {
        Route::get('details/{id}', NonCustodialConvictsDetail::class)->name('non-custodial-convicts.detail');
        Route::get('pdf/{id}', NonCustodialConvictController::class)->name('non-custodial-convict.pdf');
        Route::get('report', NonCustodialConvictsReport::class)->name('non-custodial-convicts.report');
    });
    Route::prefix('case-files')->group(function () {
        Route::get('details/{id}', CaseFilesDetail::class)->name('case-files-detail');
    });
    Route::prefix('legal-advices')->group(function () {
        Route::get('details/{id}', LegalAdvicesDetail::class)->name('legal-advices.detail');
    });
    Route::prefix('information_filed')->group(function () {
        Route::get('details/{id}', InformationFiledDetail::class)->name('information-filed.detail');
    });
    Route::prefix('pod-reports')->group(function () {
        Route::get('details/{id}', PodReportsDetail::class)->name('pod-reports.detail');
    });
    Route::prefix('dpp-case-files')->group(function () {
        Route::get('detail/{id}', DppCaseFilesDetail::class)->name('dpp-case-files.detail');
    });
    Route::prefix('dpp-legal-advices')->group(function () {
        Route::get('detail/{id}', DppLegalAdvicesDetail::class)->name('dpp-legal-advices.detail');
    });
    Route::prefix('dpp-information-filed')->group(function () {
        Route::get('detail/{id}', DppInformationFiledDetail::class)->name('dpp-information-filed.detail');
    });
    Route::prefix('non-custodial-reports')->group(function () {
        Route::prefix('pre-sentence-supervision-intake-form')->group(function () {
            Route::get('detail/{id}', PreSentenceSupervisionIntakeFormDetail::class)->name('non-custodial-reports.pre-sentence-supervision-intake-form.detail');
        });
        Route::prefix('pre-sentence-fast-delivery-form')->group(function () {
            Route::get('detail/{id}', PreSentenceFastDeliveryFormDetail::class)->name('non-custodial-reports.pre-sentence-fast-delivery-form.detail');
        });
        Route::prefix('non-custodial-sentence-progress-report')->group(function () {
            Route::get('detail/{id}', NonCustodialSentenceProgressReportDetail::class)->name('non-custodial-reports.non-custodial-sentence-progress-report.detail');
        });
        Route::prefix('non-custodial-sentence-breach-form')->group(function () {
            Route::get('detail/{id}', NonCustodialSentenceBreachFormDetail::class)->name('non-custodial-reports.non-custodial-sentence-breach-form.detail');
        });
        Route::prefix('non-custodial-sentence-completion-form')->group(function () {
            Route::get('detail/{id}', NonCustodialSentenceCompletionFormDetail::class)->name('non-custodial-reports.non-custodial-sentence-completion-form.detail');
        });
        Route::prefix('same-day-community-service-assessment-form')->group(function () {
            Route::get('detail/{id}', SameDayCommunityServiceAssessmentFormDetail::class)->name('non-custodial-reports.same-day-community-service-assessment-form.detail');
        });
        Route::prefix('consent-form')->group(function () {
            Route::get('detail/{id}', ConsentFormDetail::class)->name('non-custodial-reports.consent-form.detail');
        });
        Route::prefix('case-management-plan')->group(function () {
            Route::get('detail/{id}', CaseManagementPlanDetail::class)->name('non-custodial-reports.case-management-plan.detail');
        });
        Route::prefix('non-custodial-service-record')->group(function () {
            Route::get('detail/{id}', NonCustodialServiceRecordDetail::class)->name('non-custodial-reports.non-custodial-service-record.detail');
        });
        Route::prefix('warning-letter')->group(function () {
            Route::get('detail/{id}', WarningLetterDetail::class)->name('non-custodial-reports.warning-letter.detail');
        });
        Route::prefix('final-warning-of-breach-proceeding')->group(function () {
            Route::get('detail/{id}', FinalWarningOfBreachProceedingDetail::class)->name('non-custodial-reports.final-warning-of-breach-proceeding.detail');
        });
        Route::prefix('restoration-intervention-screening-form')->group(function () {
            Route::get('detail/{id}', RestorationInterventionScreeningFormDetail::class)->name('non-custodial-reports.restoration-intervention-screening-form.detail');
        });
        Route::prefix('failure-to-observe-condition-form')->group(function () {
            Route::get('detail/{id}', FailureToObserveConditionFormDetail::class)->name('non-custodial-reports.failure-to-observe-condition-form.detail');
        });
    });

    // File upload routes
    Route::post('upload-file', [App\Http\Controllers\FileUploadController::class, 'upload'])->name('file.upload');
    Route::delete('delete-file', [App\Http\Controllers\FileUploadController::class, 'delete'])->name('file.delete');
});
