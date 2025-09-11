<div x-data="{
    suspect: false,
    suspectSelect: false,
    report: false,
    party: false,
    partySelect: false,
    convict: false,
    returns: false,
    caseSelect: false,
    inmate: false,
    nonCustodialConvict: false,
    caseSelectBroughtover: false,
    caseSelectCurrentquarter: false
}"
     x-on:show-create-suspect.window="suspect = true"
     x-on:show-select-suspect.window="suspectSelect = true"
     x-on:show-create-report.window="report = true"
     x-on:show-create-party.window="party = true"
     x-on:show-select-party.window="partySelect = true"
     x-on:show-create-convict.window="convict = true"
     x-on:show-create-return.window="returns = true"
     x-on:show-select-case.window="caseSelect = true"
     x-on:show-create-inmate.window="inmate = true"
     x-on:show-create-non-custodial-convict.window="nonCustodialConvict = true"
     x-on:show-select-case-broughtover.window="caseSelectBroughtover = true"
     x-on:show-select-case-currentquarter.window="caseSelectCurrentquarter = true">
    @if (auth()->user()->can('create suspect'))
        <div x-cloak
             x-show="suspect"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="suspect"
             x-on:keydown.esc.window="suspect = false"
             x-on:click.self="suspect = false"
             x-on:new_suspect_added.window="suspect = false"
             class="z-60 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.suspect />
        </div>
    @endif

    @if (auth()->user()->can('view suspects'))
        <div x-cloak
             x-show="suspectSelect"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="suspectSelect"
             x-on:keydown.esc.window="suspectSelect = false"
             x-on:click.self="suspectSelect = false"
             class="z-60 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.suspects />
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
             class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.reports.create />
        </div>
    @endif

    @if (auth()->user()->can('create party'))
        <div x-cloak
             x-show="party"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="party"
             x-on:keydown.esc.window="party = false"
             x-on:click.self="party = false"
             x-on:new_party_added.window="party = false"
             class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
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
             class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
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
             class="z-60 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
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
             class="z-60 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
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
             class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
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
             class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.returns.create />
        </div>
    @endif

    @if (auth()->user()->can('view cases') || auth()->user()->can('view court cases'))
        <!-- Brought Over Cases Selection Modal -->
        <div x-cloak
             x-show="caseSelectBroughtover"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectBroughtover"
             x-on:keydown.esc.window="caseSelectBroughtover = false"
             x-on:click.self="caseSelectBroughtover = false"
             class="z-60 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
                <livewire:app.case.create.cases event-prefix="broughtover" />
            </div>
        </div>
    @endif

    @if (auth()->user()->can('view cases') || auth()->user()->can('view court cases'))
        <!-- Current Quarter Cases Selection Modal -->
        <div x-cloak
             x-show="caseSelectCurrentquarter"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="caseSelectCurrentquarter"
             x-on:keydown.esc.window="caseSelectCurrentquarter = false"
             x-on:click.self="caseSelectCurrentquarter = false"
             class="z-60 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <div class="h-full w-full">
                <livewire:app.case.create.cases event-prefix="currentquarter" />
            </div>
        </div>
    @endif
</div>
