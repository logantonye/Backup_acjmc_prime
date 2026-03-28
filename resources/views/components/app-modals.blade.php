<div x-data="{
    modalIsOpen: false,
    witness: false,
    editVictim: false,
    editWitness: false,
    suspect: false,
    selectSuspect: false,
    selectConvict: false,
    selectNonCustodialConvict: false,
    report: false,
    party: false,
    partySelect: false,
    convict: false,
    returns: false,
    caseSelect: false,
    editCase: false,
    editCourtCase: false,
    editParty: false,
    editConvict: false,
    inmate: false,
    selectInmate: false,
    nonCustodialConvict: false,
    caseSelectBroughtover: false,
    caseSelectCurrentquarter: false,
    caseSelectAssigned: false,
    caseSelectDisposed: false,
    caseSelectAssignedCriminalCharges: false,
    caseSelectAssignedRemandApplications: false,
    caseSelectAssignedContinuedDetention: false,
    caseSelectAssignedPrivateComplaints: false,
    caseSelectAssignedOldDppCases: false,
    caseSelectDisposedCriminalCharges: false,
    caseSelectDisposedRemandApplications: false,
    caseSelectDisposedContinuedDetention: false,
    caseSelectDisposedPrivateComplaints: false,
    caseSelectDisposedOldDppCases: false,
    courtCaseSelectAssignedCriminalCasesHc: false,
    courtCaseSelectAssignedBailApplicationsHc: false,
    courtCaseSelectAssignedCriminalAppealsHc: false,
    courtCaseSelectDisposedCriminalCasesHc: false,
    courtCaseSelectDisposedBailApplicationsHc: false,
    courtCaseSelectDisposedCriminalAppealsHc: false,
    sendCaseFile: false,
    podReport: false,
    oldCase: false,
    sendDppCaseFile: false,
    preSentenceSupervisionIntakeForm: false,
    preSentenceFastDeliveryForm: false,
    nonCustodialSentenceProgressReport: false,
    nonCustodialSentenceBreachForm: false,
    nonCustodialSentenceCompletionForm: false,
    sameDayCommunityServiceAssessmentForm: false,
    consentForm: false,
    caseManagementPlan: false,
    nonCustodialServiceRecord: false,
    warningLetter: false,
    finalWarningOfBreachProceeding: false,
    restorationInterventionScreeningForm: false,
    failureToObserveConditionForm: false,
}"
     x-on:show-create-victim.window="modalIsOpen = true"
     x-on:show-create-witness.window="witness = true"
     x-on:show-edit-victim.window="editVictim = true"
     x-on:show-edit-witness.window="editWitness = true"
     x-on:show-create-suspect.window="suspect = true"
     x-on:show-select-suspect.window="selectSuspect = true"
     x-on:show-select-inmate.window="selectInmate = true"
     x-on:show-select-convict.window="selectConvict = true"
     x-on:show-select-non-custodial-convict.window="selectNonCustodialConvict = true"
     x-on:show-create-report.window="report = true"
     x-on:show-create-party.window="party = true"
     x-on:show-select-party.window="partySelect = true"
     x-on:show-create-convict.window="convict = true"
     x-on:show-create-return.window="returns = true"
     x-on:show-select-case.window="caseSelect = true"
     x-on:show-edit-case.window="editCase = true"
     x-on:show-edit-court-case.window="editCourtCase = true"
     x-on:show-edit-party.window="editParty = true"
     x-on:show-edit-convict.window="editConvict = true"
     x-on:show-create-inmate.window="inmate = true"
     x-on:show-create-non-custodial-convict.window="nonCustodialConvict = true"
     x-on:show-select-case-broughtover.window="caseSelectBroughtover = true"
     x-on:show-select-case-currentquarter.window="caseSelectCurrentquarter = true"
     x-on:show-select-case-assigned.window="caseSelectAssigned = true"
     x-on:show-select-case-disposed.window="caseSelectDisposed = true"
     x-on:show-select-case-assigned-criminal-charges.window="caseSelectAssignedCriminalCharges = true"
     x-on:show-select-case-assigned-remand-applications.window="caseSelectAssignedRemandApplications = true"
     x-on:show-select-case-assigned-continued-detention.window="caseSelectAssignedContinuedDetention = true"
     x-on:show-select-case-assigned-private-complaints.window="caseSelectAssignedPrivateComplaints = true"
     x-on:show-select-case-assigned-old-dpp-cases.window="caseSelectAssignedOldDppCases = true"
     x-on:show-select-case-disposed-criminal-charges.window="caseSelectDisposedCriminalCharges = true"
     x-on:show-select-case-disposed-remand-applications.window="caseSelectDisposedRemandApplications = true"
     x-on:show-select-case-disposed-continued-detention.window="caseSelectDisposedContinuedDetention = true"
     x-on:show-select-case-disposed-private-complaints.window="caseSelectDisposedPrivateComplaints = true"
     x-on:show-select-case-disposed-old-dpp-cases.window="caseSelectDisposedOldDppCases = true"
     x-on:show-select-court-case-assigned-criminal-cases-hc.window="courtCaseSelectAssignedCriminalCasesHc = true"
     x-on:show-select-court-case-assigned-bail-applications-hc.window="courtCaseSelectAssignedBailApplicationsHc = true"
     x-on:show-select-court-case-assigned-criminal-appeals-hc.window="courtCaseSelectAssignedCriminalAppealsHc = true"
     x-on:show-select-court-case-disposed-criminal-cases-hc.window="courtCaseSelectDisposedCriminalCasesHc = true"
     x-on:show-select-court-case-disposed-bail-applications-hc.window="courtCaseSelectDisposedBailApplicationsHc = true"
     x-on:show-select-court-case-disposed-criminal-appeals-hc.window="courtCaseSelectDisposedCriminalAppealsHc = true"
     x-on:show-send-case-file.window="sendCaseFile = true"
     x-on:show-send-dpp-case-file.window="sendDppCaseFile = true"
     x-on:show-create-pod-report.window="podReport = true"
     x-on:show-send-old-case-file.window="oldCase = true"
     x-on:show-create-pre-sentence-supervision-intake-form.window="preSentenceSupervisionIntakeForm = true"
     x-on:show-create-pre-sentence-fast-delivery-form.window="preSentenceFastDeliveryForm = true"
     x-on:show-create-non-custodial-sentence-progress-report.window="nonCustodialSentenceProgressReport = true"
     x-on:show-create-non-custodial-sentence-breach-form.window="nonCustodialSentenceBreachForm = true"
     x-on:show-create-non-custodial-sentence-completion-form.window="nonCustodialSentenceCompletionForm = true"
     x-on:show-create-same-day-community-service-assessment-form.window="sameDayCommunityServiceAssessmentForm = true"
     x-on:show-create-consent-form.window="consentForm = true"
     x-on:show-create-case-management-plan.window="caseManagementPlan = true"
     x-on:show-create-non-custodial-service-record.window="nonCustodialServiceRecord = true"
     x-on:show-create-warning-letter.window="warningLetter = true"
     x-on:show-create-final-warning-of-breach-proceeding.window="finalWarningOfBreachProceeding = true"
     x-on:show-create-restoration-intervention-screening-form.window="restorationInterventionScreeningForm = true"
     x-on:show-create-failure-to-observe-condition-form.window="failureToObserveConditionForm = true">

    @can('file complaints')
        <!-- Victim Creation Modal -->
        <div x-cloak
             x-show="modalIsOpen"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="modalIsOpen"
             x-on:keydown.esc.window="modalIsOpen = false"
             x-on:click.self="modalIsOpen = false"
             x-on:new_victim_added="modalIsOpen = false"
             class="z-6 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="victimModalTitle">
            <livewire:app.complaints.create.victim />
        </div>

        <!-- Witness Creation Modal -->
        <div x-cloak
             x-show="witness"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="witness"
             x-on:keydown.esc.window="witness = false"
             x-on:click.self="witness = false"
             x-on:new_witness_added="witness = false"
             class="z-6 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="witnessModalTitle">
            <livewire:app.complaints.create.witness />
        </div>

        <!-- Victim Edit Modal -->
        <div x-cloak
             x-show="editVictim"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="editVictim"
             x-on:keydown.esc.window="editVictim = false"
             x-on:click.self="editVictim = false"
             x-on:victim_updated="editVictim = false"
             class="z-6 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="editVictimModalTitle">
            <livewire:app.complaints.edit.victim />
        </div>

        <!-- Witness Edit Modal -->
        <div x-cloak
             x-show="editWitness"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="editWitness"
             x-on:keydown.esc.window="editWitness = false"
             x-on:click.self="editWitness = false"
             x-on:witness_updated="editWitness = false"
             class="z-6 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="editWitnessModalTitle">
            <livewire:app.complaints.edit.witness />
        </div>
    @endcan

    @if (auth()->user()->can('create suspect'))
        <div x-cloak
             x-show="suspect"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="suspect"
             x-on:keydown.esc.window="suspect = false"
             x-on:click.self="suspect = false"
             x-on:suspect-created-broadcast.window="suspect = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.suspect />
        </div>
    @endif

    @if (auth()->user()->can('view suspects'))
        <div x-cloak
             x-show="selectSuspect"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="selectSuspect"
             x-on:keydown.esc.window="selectSuspect = false"
             x-on:click.self="selectSuspect = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.suspects />
        </div>
    @endif

    @if (auth()->user()->can('view inmates'))
        <div x-cloak
             x-show="selectInmate"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="selectInmate"
             x-on:keydown.esc.window="selectInmate = false"
             x-on:click.self="selectInmate = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.inmates.create.inmates />
        </div>
    @endif

    @if (auth()->user()->can('view convicts'))
        <div x-cloak
             x-show="selectConvict"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="selectConvict"
             x-on:keydown.esc.window="selectConvict = false"
             x-on:click.self="selectConvict = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.reports.create.convicts />
        </div>
    @endif

    @if (auth()->user()->can('view non custodial convicts'))
        <div x-cloak
             x-show="selectNonCustodialConvict"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="selectNonCustodialConvict"
             x-on:keydown.esc.window="selectNonCustodialConvict = false"
             x-on:click.self="selectNonCustodialConvict = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.reports.create.non-custodial-convicts />
        </div>
    @endif

    @if (auth()->user()->can('create report'))
        <div x-cloak
             x-show="report"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="report"
             x-on:keydown.esc.window="report = false"
             x-on:click.self="report = false"
             x-on:report-created.window="report = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.reports.create />
        </div>
    @endif

    @if (auth()->user()->can('create pod report'))
        <div x-cloak
             x-show="podReport"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="podReport"
             x-on:keydown.esc.window="podReport = false"
             x-on:click.self="podReport = false"
             x-on:pod-report-created.window="podReport = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.pod-reports.create />
        </div>
    @endif

    @if (auth()->user()->can('create party'))
        <div x-cloak
             x-show="party"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="party"
             x-on:keydown.esc.window="party = false"
             x-on:click.self="party = false"
             x-on:party-created-broadcast.window="party = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
<<<<<<< HEAD
            {{-- <livewire:app.case.create.party /> --}}
=======
            <livewire:app.case.create.party />
>>>>>>> main
        </div>
    @endif

    @if (auth()->user()->can('create inmate'))
        <div x-cloak
             x-show="inmate"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="inmate"
             x-on:keydown.esc.window="inmate = false"
             x-on:click.self="inmate = false"
             x-on:inmate-created.window="inmate = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.inmates.create />
        </div>
    @endif

    @if (auth()->user()->can('view parties'))
        <div x-cloak
             x-show="partySelect"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="partySelect"
             x-on:keydown.esc.window="partySelect = false"
             x-on:click.self="partySelect = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
<<<<<<< HEAD
            {{-- <livewire:app.case.create.parties /> --}}
=======
            <livewire:app.case.create.parties />
>>>>>>> main
        </div>
    @endif

    @if (auth()->user()->can('create convict'))
        <div x-cloak
             x-show="convict"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="convict"
             x-on:keydown.esc.window="convict = false"
             x-on:click.self="convict = false"
             x-on:new_convict_added.window="convict = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.convicts.create />
        </div>
    @endif

    @if (auth()->user()->can('create non custodial convict'))
        <div x-cloak
             x-show="nonCustodialConvict"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="nonCustodialConvict"
             x-on:keydown.esc.window="nonCustodialConvict = false"
             x-on:click.self="nonCustodialConvict = false"
             x-on:non-custodial-convict-created.window="nonCustodialConvict = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-convicts.create />
        </div>
    @endif

    @if (auth()->user()->can('create return'))
        <div x-cloak
             x-show="returns"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="returns"
             x-on:keydown.esc.window="returns = false"
             x-on:click.self="returns = false"
             x-on:new_return_added.window="returns = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.returns.create />
        </div>
    @endif

    @if (auth()->user()->can('view cases') || auth()->user()->can('view court cases'))
        <div x-cloak
             x-show="caseSelectBroughtover"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectBroughtover"
             x-on:keydown.esc.window="caseSelectBroughtover = false"
             x-on:click.self="caseSelectBroughtover = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="broughtover" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="broughtover" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectCurrentquarter"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectCurrentquarter"
             x-on:keydown.esc.window="caseSelectCurrentquarter = false"
             x-on:click.self="caseSelectCurrentquarter = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="currentquarter" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="currentquarter" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectAssigned"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectAssigned"
             x-on:keydown.esc.window="caseSelectAssigned = false"
             x-on:click.self="caseSelectAssigned = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="assigned" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="assigned" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectDisposed"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectDisposed"
             x-on:keydown.esc.window="caseSelectDisposed = false"
             x-on:click.self="caseSelectDisposed = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="disposed" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="disposed" />
>>>>>>> main
            </div>
        </div>

        <!-- Part B - Assigned Cases by Category -->
        <div x-cloak
             x-show="caseSelectAssignedCriminalCharges"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectAssignedCriminalCharges"
             x-on:keydown.esc.window="caseSelectAssignedCriminalCharges = false"
             x-on:click.self="caseSelectAssignedCriminalCharges = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="assigned-criminal-charges" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="assigned-criminal-charges" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectAssignedRemandApplications"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectAssignedRemandApplications"
             x-on:keydown.esc.window="caseSelectAssignedRemandApplications = false"
             x-on:click.self="caseSelectAssignedRemandApplications = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="assigned-remand-applications" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="assigned-remand-applications" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectAssignedContinuedDetention"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectAssignedContinuedDetention"
             x-on:keydown.esc.window="caseSelectAssignedContinuedDetention = false"
             x-on:click.self="caseSelectAssignedContinuedDetention = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="assigned-continued-detention" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="assigned-continued-detention" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectAssignedPrivateComplaints"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectAssignedPrivateComplaints"
             x-on:keydown.esc.window="caseSelectAssignedPrivateComplaints = false"
             x-on:click.self="caseSelectAssignedPrivateComplaints = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="assigned-private-complaints" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="assigned-private-complaints" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectAssignedOldDppCases"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectAssignedOldDppCases"
             x-on:keydown.esc.window="caseSelectAssignedOldDppCases = false"
             x-on:click.self="caseSelectAssignedOldDppCases = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="assigned-old-dpp-cases" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="assigned-old-dpp-cases" />
>>>>>>> main
            </div>
        </div>

        <!-- Part C - Disposed Cases by Category -->
        <div x-cloak
             x-show="caseSelectDisposedCriminalCharges"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectDisposedCriminalCharges"
             x-on:keydown.esc.window="caseSelectDisposedCriminalCharges = false"
             x-on:click.self="caseSelectDisposedCriminalCharges = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="disposed-criminal-charges" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="disposed-criminal-charges" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectDisposedRemandApplications"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectDisposedRemandApplications"
             x-on:keydown.esc.window="caseSelectDisposedRemandApplications = false"
             x-on:click.self="caseSelectDisposedRemandApplications = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="disposed-remand-applications" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="disposed-remand-applications" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectDisposedContinuedDetention"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectDisposedContinuedDetention"
             x-on:keydown.esc.window="caseSelectDisposedContinuedDetention = false"
             x-on:click.self="caseSelectDisposedContinuedDetention = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="disposed-continued-detention" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="disposed-continued-detention" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectDisposedPrivateComplaints"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectDisposedPrivateComplaints"
             x-on:keydown.esc.window="caseSelectDisposedPrivateComplaints = false"
             x-on:click.self="caseSelectDisposedPrivateComplaints = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="disposed-private-complaints" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="disposed-private-complaints" />
>>>>>>> main
            </div>
        </div>

        <div x-cloak
             x-show="caseSelectDisposedOldDppCases"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectDisposedOldDppCases"
             x-on:keydown.esc.window="caseSelectDisposedOldDppCases = false"
             x-on:click.self="caseSelectDisposedOldDppCases = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
<<<<<<< HEAD
                {{-- <livewire:app.case.create.cases event-prefix="disposed-old-dpp-cases" /> --}}
=======
                <livewire:app.case.create.cases event-prefix="disposed-old-dpp-cases" />
>>>>>>> main
            </div>
        </div>
    @endif

    @if (auth()->user()->can('view court cases'))
        <!-- High Court - Part B - Assigned Court Cases by Category -->
        <div x-cloak
             x-show="courtCaseSelectAssignedCriminalCasesHc"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="courtCaseSelectAssignedCriminalCasesHc"
             x-on:keydown.esc.window="courtCaseSelectAssignedCriminalCasesHc = false"
             x-on:click.self="courtCaseSelectAssignedCriminalCasesHc = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
                <livewire:app.court-case.create.court-cases event-prefix="assigned-criminal-cases-hc" />
            </div>
        </div>

        <div x-cloak
             x-show="courtCaseSelectAssignedBailApplicationsHc"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="courtCaseSelectAssignedBailApplicationsHc"
             x-on:keydown.esc.window="courtCaseSelectAssignedBailApplicationsHc = false"
             x-on:click.self="courtCaseSelectAssignedBailApplicationsHc = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
                <livewire:app.court-case.create.court-cases event-prefix="assigned-bail-applications-hc" />
            </div>
        </div>

        <div x-cloak
             x-show="courtCaseSelectAssignedCriminalAppealsHc"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="courtCaseSelectAssignedCriminalAppealsHc"
             x-on:keydown.esc.window="courtCaseSelectAssignedCriminalAppealsHc = false"
             x-on:click.self="courtCaseSelectAssignedCriminalAppealsHc = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
                <livewire:app.court-case.create.court-cases event-prefix="assigned-criminal-appeals-hc" />
            </div>
        </div>

        <!-- High Court - Part C - Disposed Court Cases by Category -->
        <div x-cloak
             x-show="courtCaseSelectDisposedCriminalCasesHc"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="courtCaseSelectDisposedCriminalCasesHc"
             x-on:keydown.esc.window="courtCaseSelectDisposedCriminalCasesHc = false"
             x-on:click.self="courtCaseSelectDisposedCriminalCasesHc = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
                <livewire:app.court-case.create.court-cases event-prefix="disposed-criminal-cases-hc" />
            </div>
        </div>

        <div x-cloak
             x-show="courtCaseSelectDisposedBailApplicationsHc"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="courtCaseSelectDisposedBailApplicationsHc"
             x-on:keydown.esc.window="courtCaseSelectDisposedBailApplicationsHc = false"
             x-on:click.self="courtCaseSelectDisposedBailApplicationsHc = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
                <livewire:app.court-case.create.court-cases event-prefix="disposed-bail-applications-hc" />
            </div>
        </div>

        <div x-cloak
             x-show="courtCaseSelectDisposedCriminalAppealsHc"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="courtCaseSelectDisposedCriminalAppealsHc"
             x-on:keydown.esc.window="courtCaseSelectDisposedCriminalAppealsHc = false"
             x-on:click.self="courtCaseSelectDisposedCriminalAppealsHc = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
                <livewire:app.court-case.create.court-cases event-prefix="disposed-criminal-appeals-hc" />
            </div>
        </div>
    @endif

    @if (auth()->user()->can('create case'))
        <!-- Case Edit Modal -->
        <div x-cloak
             x-show="editCase"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="editCase"
             x-on:keydown.esc.window="editCase = false"
             x-on:click.self="editCase = false"
             x-on:case-updated.window="editCase = false"
             class="z-3 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="editCaseModalTitle">
            <livewire:app.cases.edit />
        </div>
    @endif

    @if (auth()->user()->can('create court case'))
        <!-- Court Case Edit Modal -->
        <div x-cloak
             x-show="editCourtCase"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="editCourtCase"
             x-on:keydown.esc.window="editCourtCase = false"
             x-on:click.self="editCourtCase = false"
             x-on:court-case-updated.window="editCourtCase = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="editCourtCaseModalTitle">
            <livewire:app.court-cases.edit />
        </div>
    @endif

    @if (auth()->user()->can('create party'))
        <!-- Party Edit Modal -->
        <div x-cloak
             x-show="editParty"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="editParty"
             x-on:keydown.esc.window="editParty = false"
             x-on:click.self="editParty = false"
             x-on:party-updated.window="editParty = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="editPartyModalTitle">
            <livewire:app.parties.edit />
        </div>
    @endif

    @if (auth()->user()->can('create convict'))
        <!-- Convict Edit Modal -->
        <div x-cloak
             x-show="editConvict"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="editConvict"
             x-on:keydown.esc.window="editConvict = false"
             x-on:click.self="editConvict = false"
             x-on:convict-updated.window="editConvict = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="editConvictModalTitle">
            <livewire:app.convicts.edit />
        </div>
    @endif

    @if (auth()->user()->can('send case file'))
        <div x-cloak
             x-show="sendCaseFile"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="sendCaseFile"
             x-on:keydown.esc.window="sendCaseFile = false"
             x-on:click.self="sendCaseFile = false"
             x-on:case_file_sent.window="sendCaseFile = false"
             class="z-3 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.case-files.create />
        </div>
    @endif

    @if (auth()->user()->can('send dpp case file'))
        <div x-cloak
             x-show="sendDppCaseFile"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="sendDppCaseFile"
             x-on:keydown.esc.window="sendDppCaseFile = false"
             x-on:click.self="sendDppCaseFile = false"
             x-on:case_file_sent.window="sendDppCaseFile = false"
             class="z-3 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.dpp-case-files.create />
        </div>
    @endif

    @if (auth()->user()->can('create old case file'))
        <div x-cloak
             x-show="oldCase"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="oldCase"
             x-on:keydown.esc.window="oldCase = false"
             x-on:click.self="oldCase = false"
             x-on:case_file_sent.window="oldCase = false"
             class="z-3 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.old-cases.create />
        </div>
    @endif

    @can('create non custodial report')
        {{-- Pre-Sentence Supervision Intake Form --}}
        <div x-cloak
             x-show="preSentenceSupervisionIntakeForm"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="preSentenceSupervisionIntakeForm"
             x-on:keydown.esc.window="preSentenceSupervisionIntakeForm = false"
             x-on:click.self="preSentenceSupervisionIntakeForm = false"
             x-on:pre-sentence-supervision-intake-form-created.window="preSentenceSupervisionIntakeForm = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.pre-sentence-supervision-intake-form.create />
        </div>

        {{-- Pre-Sentence Fast Delivery Form --}}
        <div x-cloak
             x-show="preSentenceFastDeliveryForm"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="preSentenceFastDeliveryForm"
             x-on:keydown.esc.window="preSentenceFastDeliveryForm = false"
             x-on:click.self="preSentenceFastDeliveryForm = false"
             x-on:pre-sentence-fast-delivery-form-created.window="preSentenceFastDeliveryForm = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.pre-sentence-fast-delivery-form.create />
        </div>

        {{-- Non-Custodial Sentence Progress Report --}}
        <div x-cloak
             x-show="nonCustodialSentenceProgressReport"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="nonCustodialSentenceProgressReport"
             x-on:keydown.esc.window="nonCustodialSentenceProgressReport = false"
             x-on:click.self="nonCustodialSentenceProgressReport = false"
             x-on:non-custodial-sentence-progress-report-created.window="nonCustodialSentenceProgressReport = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.non-custodial-sentence-progress-report.create />
        </div>

        {{-- Non-Custodial Sentence Breach Form --}}
        <div x-cloak
             x-show="nonCustodialSentenceBreachForm"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="nonCustodialSentenceBreachForm"
             x-on:keydown.esc.window="nonCustodialSentenceBreachForm = false"
             x-on:click.self="nonCustodialSentenceBreachForm = false"
             x-on:non-custodial-sentence-breach-form-created.window="nonCustodialSentenceBreachForm = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.non-custodial-sentence-breach-form.create />
        </div>

        {{-- Non-Custodial Sentence Completion Form --}}
        <div x-cloak
             x-show="nonCustodialSentenceCompletionForm"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="nonCustodialSentenceCompletionForm"
             x-on:keydown.esc.window="nonCustodialSentenceCompletionForm = false"
             x-on:click.self="nonCustodialSentenceCompletionForm = false"
             x-on:non-custodial-sentence-completion-form-created.window="nonCustodialSentenceCompletionForm = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.non-custodial-sentence-completion-form.create />
        </div>

        {{-- Same Day Community Service Assessment Form --}}
        <div x-cloak
             x-show="sameDayCommunityServiceAssessmentForm"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="sameDayCommunityServiceAssessmentForm"
             x-on:keydown.esc.window="sameDayCommunityServiceAssessmentForm = false"
             x-on:click.self="sameDayCommunityServiceAssessmentForm = false"
             x-on:same-day-community-service-assessment-form-created.window="sameDayCommunityServiceAssessmentForm = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.same-day-community-service-assessment-form.create />
        </div>

        {{-- Consent Form --}}
        <div x-cloak
             x-show="consentForm"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="consentForm"
             x-on:keydown.esc.window="consentForm = false"
             x-on:click.self="consentForm = false"
             x-on:consent-form-created.window="consentForm = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.consent-form.create />
        </div>

        {{-- Case Management Plan --}}
        <div x-cloak
             x-show="caseManagementPlan"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseManagementPlan"
             x-on:keydown.esc.window="caseManagementPlan = false"
             x-on:click.self="caseManagementPlan = false"
             x-on:case-management-plan-created.window="caseManagementPlan = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.case-management-plan.create />
        </div>

        {{-- Non-Custodial Service Record --}}
        <div x-cloak
             x-show="nonCustodialServiceRecord"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="nonCustodialServiceRecord"
             x-on:keydown.esc.window="nonCustodialServiceRecord = false"
             x-on:click.self="nonCustodialServiceRecord = false"
             x-on:non-custodial-service-record-created.window="nonCustodialServiceRecord = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.non-custodial-service-record.create />
        </div>

        {{-- Warning Letter --}}
        <div x-cloak
             x-show="warningLetter"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="warningLetter"
             x-on:keydown.esc.window="warningLetter = false"
             x-on:click.self="warningLetter = false"
             x-on:warning-letter-created.window="warningLetter = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.warning-letter.create />
        </div>

        {{-- Final Warning of Breach Proceeding --}}
        <div x-cloak
             x-show="finalWarningOfBreachProceeding"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="finalWarningOfBreachProceeding"
             x-on:keydown.esc.window="finalWarningOfBreachProceeding = false"
             x-on:click.self="finalWarningOfBreachProceeding = false"
             x-on:final-warning-of-breach-proceeding-created.window="finalWarningOfBreachProceeding = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.final-warning-of-breach-proceeding.create />
        </div>

        {{-- Restoration Intervention Screening Form --}}
        <div x-cloak
             x-show="restorationInterventionScreeningForm"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="restorationInterventionScreeningForm"
             x-on:keydown.esc.window="restorationInterventionScreeningForm = false"
             x-on:click.self="restorationInterventionScreeningForm = false"
             x-on:restoration-intervention-screening-form-created.window="restorationInterventionScreeningForm = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.restoration-intervention-screening-form.create />
        </div>

        {{-- Failure to Observe Condition Form --}}
        <div x-cloak
             x-show="failureToObserveConditionForm"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="failureToObserveConditionForm"
             x-on:keydown.esc.window="failureToObserveConditionForm = false"
             x-on:click.self="failureToObserveConditionForm = false"
             x-on:failure-to-observe-condition-form-created.window="failureToObserveConditionForm = false"
             class="z-4 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.non-custodial-reports.failure-to-observe-condition-form.create />
        </div>
    @endcan
</div>
