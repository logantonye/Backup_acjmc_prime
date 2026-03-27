<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Return Detail</title>
        <link rel="stylesheet"
              href="{{ public_path('pdf/pdf.css') }}">
    </head>

    <body>
        <!-- Fixed Header -->
        <header>
            <table class="pdf-header-table">
                <tr>
                    <td class="pdf-header-cell">
                        <img src="{{ public_path('assets/logo.png') }}"
                             alt="Logo"
                             class="pdf-header-logo">
                        <div class="pdf-header-text">
                            <span class="pdf-header-app">{{ config('app.name') }}</span>
                            <span class="pdf-header-title">Return Information</span>
                            <span class="pdf-header-meta">{{ $return->type?->name }}
                                ({{ $return->started_at->format('M Y') }} -
                                {{ $return->ended_at->format('M Y') }})</span>
                        </div>
                    </td>
                </tr>
            </table>
        </header>

        <!-- Fixed Footer -->
        <footer>
            Page <span class="pagenum"></span>
        </footer>

        <div class="main-content">
            <!-- Court Information Card -->
            <div class="card">
                <h3>Court Information</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell">
                            <h5>Return Type</h5>
                            <p class="value">{{ $return->type?->name }}</p>
                        </div>
                        <div class="cell">
                            <h5>Period</h5>
                            <p class="value">{{ $return->started_at->format('F jS, Y') }} -
                                {{ $return->ended_at->format('F jS, Y') }}</p>
                        </div>
                    </div>
                    @if ($return->isMagistrateCourt())
                        <div class="row">
                            <div class="cell">
                                <h5>Court Name</h5>
                                <p class="value">{{ $return->court_name ?? 'N/A' }}</p>
                            </div>
                            <div class="cell">
                                <h5>Magistrate Name</h5>
                                <p class="value">{{ $return->magistrate_name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    @endif
                    @if ($return->isHighCourt())
                        <div class="row">
                            <div class="cell">
                                <h5>Court Name</h5>
                                <p class="value">{{ $return->court_name ?? 'N/A' }}</p>
                            </div>
                            <div class="cell">
                                <h5>Judge Name</h5>
                                <p class="value">{{ $return->judge_name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="cell">
                                <h5>Judicial Division</h5>
                                <p class="value">{{ $return->judicial_division ?? 'N/A' }}</p>
                            </div>
                            <div class="cell">
                                <h5>Status</h5>
                                <p class="status-badge status-{{ $return->status }}">
                                    {{ str($return->status)->replace('_', ' ')->title() }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if ($return->isMagistrateCourt())
                <!-- Part A - Magistrate Court - Brought Forward -->
                <div class="card">
                    <h3>Part A - Criminal Cases/Applications/Private Complaints/Old DPP Cases Brought Forward</h3>
                    <div class="grid">
                        <div class="row">
                            <div class="cell">
                                <h5>Criminal Charges Brought Forward</h5>
                                <p class="value">{{ $return->bf_criminal_charges }}</p>
                            </div>
                            <div class="cell">
                                <h5>Remand Applications Brought Forward</h5>
                                <p class="value">{{ $return->bf_remand_applications }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="cell">
                                <h5>Continued Detention Applications Brought Forward</h5>
                                <p class="value">{{ $return->bf_continued_detention }}</p>
                            </div>
                            <div class="cell">
                                <h5>Private Complaints Brought Forward</h5>
                                <p class="value">{{ $return->bf_private_complaints }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="cell">
                                <h5>Old DPP Cases Brought Forward</h5>
                                <p class="value">{{ $return->bf_old_dpp_cases }}</p>
                            </div>
                            <div class="cell"></div>
                        </div>
                    </div>
                </div>

                <!-- Part D - Magistrate Court - Pending -->
                <div class="card">
                    <h3>Part D - Criminal Cases/Applications/Private Complaints/Old DPP Cases Pending at End of Quarter
                    </h3>
                    <div class="grid">
                        <div class="row">
                            <div class="cell">
                                <h5>Criminal Charges Pending</h5>
                                <p class="value">{{ $return->pending_criminal_charges }}</p>
                            </div>
                            <div class="cell">
                                <h5>Remand Applications Pending</h5>
                                <p class="value">{{ $return->pending_remand_applications }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="cell">
                                <h5>Continued Detention Applications Pending</h5>
                                <p class="value">{{ $return->pending_continued_detention }}</p>
                            </div>
                            <div class="cell">
                                <h5>Private Complaints Pending</h5>
                                <p class="value">{{ $return->pending_private_complaints }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="cell">
                                <h5>Old DPP Cases Pending</h5>
                                <p class="value">{{ $return->pending_old_dpp_cases }}</p>
                            </div>
                            <div class="cell"></div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($return->isHighCourt())
                <!-- Part A - High Court - Brought Forward -->
                <div class="card">
                    <h3>Part A - Criminal Cases/Bail Applications/Criminal Appeals Brought Forward</h3>
                    <div class="grid">
                        <div class="row">
                            <div class="cell">
                                <h5>Criminal Cases Brought Forward</h5>
                                <p class="value">{{ $return->bf_criminal_cases_hc }}</p>
                            </div>
                            <div class="cell">
                                <h5>Bail Applications Brought Forward</h5>
                                <p class="value">{{ $return->bf_bail_applications }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="cell">
                                <h5>Criminal Appeals Brought Forward</h5>
                                <p class="value">{{ $return->bf_criminal_appeals }}</p>
                            </div>
                            <div class="cell"></div>
                        </div>
                    </div>
                </div>

                <!-- Part D - High Court - Pending -->
                <div class="card">
                    <h3>Part D - Criminal Cases/Bail Applications/Criminal Appeals Pending at End of Quarter</h3>
                    <div class="grid">
                        <div class="row">
                            <div class="cell">
                                <h5>Criminal Cases Pending</h5>
                                <p class="value">{{ $return->pending_criminal_cases_hc }}</p>
                            </div>
                            <div class="cell">
                                <h5>Bail Applications Pending</h5>
                                <p class="value">{{ $return->pending_bail_applications }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="cell">
                                <h5>Criminal Appeals Pending</h5>
                                <p class="value">{{ $return->pending_criminal_appeals }}</p>
                            </div>
                            <div class="cell"></div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Cases Information -->
            @if ($return->cases->isNotEmpty())
                <!-- Part B - Cases Assigned in the Quarter -->
                @php $assignedCases = $return->cases->filter(fn($case) => $case->pivot->section_type == 'assigned') @endphp
                @if ($assignedCases->isNotEmpty())
                    <div class="card">
                        <h3>Part B - Criminal Cases/Applications Assigned in the Quarter</h3>
                        <div class="cases-grid">
                            @foreach ($assignedCases as $case)
                                <div class="case-row">
                                    <div class="case-cell case-title">{{ $case->charge_number }} -
                                        {{ $case->court_number }}</div>
                                    <div class="case-cell">{{ $case->status->name }}</div>
                                </div>
                                @if ($case->parties->isNotEmpty())
                                    <div class="case-row">
                                        <div class="case-cell"
                                             style="padding-left: 20px;">
                                            <strong>Parties:</strong>
                                            @foreach ($case->parties as $party)
                                                {{ $party->fullName() }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="case-cell"></div>
                                    </div>
                                @endif
                                @if ($case->offences->isNotEmpty())
                                    <div class="case-row">
                                        <div class="case-cell"
                                             style="padding-left: 20px;">
                                            <strong>Offences:</strong>
                                            @foreach ($case->offences as $offence)
                                                {{ $offence->name }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="case-cell"></div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Part C - Criminal Cases Disposed Within the Quarter -->
                @php $disposedCases = $return->cases->filter(fn($case) => $case->pivot->section_type == 'disposed') @endphp
                @if ($disposedCases->isNotEmpty())
                    <div class="card">
                        <h3>Part C - Criminal Cases/Applications Disposed Within the Quarter</h3>
                        <div class="cases-grid">
                            @foreach ($disposedCases as $case)
                                <div class="case-row">
                                    <div class="case-cell case-title">{{ $case->charge_number }} -
                                        {{ $case->court_number }}</div>
                                    <div class="case-cell">{{ $case->status->name }}</div>
                                </div>
                                @if ($case->parties->isNotEmpty())
                                    <div class="case-row">
                                        <div class="case-cell"
                                             style="padding-left: 20px;">
                                            <strong>Parties:</strong>
                                            @foreach ($case->parties as $party)
                                                {{ $party->fullName() }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="case-cell"></div>
                                    </div>
                                @endif
                                @if ($case->offences->isNotEmpty())
                                    <div class="case-row">
                                        <div class="case-cell"
                                             style="padding-left: 20px;">
                                            <strong>Offences:</strong>
                                            @foreach ($case->offences as $offence)
                                                {{ $offence->name }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="case-cell"></div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

            <!-- Court Cases Information -->
            @if ($return->courtCases->isNotEmpty())
                <!-- Part B - Court Cases Assigned in the Quarter -->
                @php $assignedCourtCases = $return->courtCases->filter(fn($case) => $case->pivot->section_type == 'assigned') @endphp
                @if ($assignedCourtCases->isNotEmpty())
                    <div class="card">
                        <h3>Part B - Criminal Cases/Bail Applications/Criminal Appeals Assigned in the Quarter</h3>
                        <div class="cases-grid">
                            @foreach ($assignedCourtCases as $case)
                                <div class="case-row">
                                    <div class="case-cell case-title">{{ $case->charge_number }} -
                                        {{ $case->court_number }}</div>
                                    <div class="case-cell">{{ $case->status->name }}</div>
                                </div>
                                @if ($case->parties->isNotEmpty())
                                    <div class="case-row">
                                        <div class="case-cell"
                                             style="padding-left: 20px;">
                                            <strong>Parties:</strong>
                                            @foreach ($case->parties as $party)
                                                {{ $party->fullName() }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="case-cell"></div>
                                    </div>
                                @endif
                                @if ($case->offences->isNotEmpty())
                                    <div class="case-row">
                                        <div class="case-cell"
                                             style="padding-left: 20px;">
                                            <strong>Offences:</strong>
                                            @foreach ($case->offences as $offence)
                                                {{ $offence->name }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="case-cell"></div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Part C - Court Criminal Cases Disposed Within the Quarter -->
                @php $disposedCourtCases = $return->courtCases->filter(fn($case) => $case->pivot->section_type == 'disposed') @endphp
                @if ($disposedCourtCases->isNotEmpty())
                    <div class="card">
                        <h3>Part C - Criminal Cases/Bail Applications/Criminal Appeals Disposed Within the Quarter</h3>
                        <div class="cases-grid">
                            @foreach ($disposedCourtCases as $case)
                                <div class="case-row">
                                    <div class="case-cell case-title">{{ $case->charge_number }} -
                                        {{ $case->court_number }}</div>
                                    <div class="case-cell">{{ $case->status->name }}</div>
                                </div>
                                @if ($case->parties->isNotEmpty())
                                    <div class="case-row">
                                        <div class="case-cell"
                                             style="padding-left: 20px;">
                                            <strong>Parties:</strong>
                                            @foreach ($case->parties as $party)
                                                {{ $party->fullName() }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="case-cell"></div>
                                    </div>
                                @endif
                                @if ($case->offences->isNotEmpty())
                                    <div class="case-row">
                                        <div class="case-cell"
                                             style="padding-left: 20px;">
                                            <strong>Offences:</strong>
                                            @foreach ($case->offences as $offence)
                                                {{ $offence->name }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="case-cell"></div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

            <!-- Files Relating to Return -->
            {{-- @if ($return->files->isNotEmpty())
                <div class="card files-container">
                    <h3>Files Relating to Return</h3>
                    <div class="files-grid">
                        @foreach ($return->files as $file)
                            <div class="file-item">
                                <p class="value">{{ $file->name }}</p>
                                <p class="value">{{ $file->size }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif --}}
        </div>
    </body>

</html>
