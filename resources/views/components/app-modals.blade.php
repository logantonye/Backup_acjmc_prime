<div x-data="{
    suspect: false,
    selectSuspect: false,
    selectConvict: false,
    report: false,
    party: false,
    partySelect: false,
    convict: false,
    returns: false,
    caseSelect: false,
    inmate: false,
    selectInmate: false,
    nonCustodialConvict: false,
    caseSelectBroughtover: false,
    caseSelectCurrentquarter: false,
    sendCaseFile: false,
    podReport: false,
    oldCase: false,
    sendDppCaseFile: false,
}"
     x-on:show-create-suspect.window="suspect = true"
     x-on:show-select-suspect.window="selectSuspect = true"
     x-on:show-select-inmate.window="selectInmate = true"
     x-on:show-select-convict.window="selectConvict = true"
     x-on:show-create-report.window="report = true"
     x-on:show-create-party.window="party = true"
     x-on:show-select-party.window="partySelect = true"
     x-on:show-create-convict.window="convict = true"
     x-on:show-create-return.window="returns = true"
     x-on:show-select-case.window="caseSelect = true"
     x-on:show-create-inmate.window="inmate = true"
     x-on:show-create-non-custodial-convict.window="nonCustodialConvict = true"
     x-on:show-select-case-broughtover.window="caseSelectBroughtover = true"
     x-on:show-select-case-currentquarter.window="caseSelectCurrentquarter = true"
     x-on:show-send-case-file.window="sendCaseFile = true"
     x-on:show-send-dpp-case-file.window="sendDppCaseFile = true"
     x-on:show-create-pod-report.window="podReport = true"
     x-on:show-send-old-case-file.window="oldCase = true">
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
            <livewire:app.case.create.party />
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
            <livewire:app.case.create.parties />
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
                <livewire:app.case.create.cases event-prefix="broughtover" />
            </div>
        </div>
    @endif

    @if (auth()->user()->can('view cases') || auth()->user()->can('view court cases'))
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
                <livewire:app.case.create.cases event-prefix="currentquarter" />
            </div>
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
</div>
