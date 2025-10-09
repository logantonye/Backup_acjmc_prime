<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Return Detail</title>
        <style>
            @page {
                margin: 100px 30px 70px 30px;
            }

            body {
                font-family: DejaVu Sans, sans-serif;
                font-size: 12px;
                color: #374151;
            }

            h3 {
                font-size: 18px;
                margin: 0 0 10px;
                border-bottom: 2px solid #d1d5db;
                padding-bottom: 5px;
            }

            h5 {
                font-size: 14px;
                margin: 10px 0 5px;
                color: #1e3a8a;
            }

            p {
                margin: 0;
                word-wrap: break-word;
            }

            .main-content {
                margin-top: 40px;
            }

            .card {
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 6px;
                padding: 15px;
                margin-bottom: 20px;
                page-break-inside: avoid;
            }

            .grid {
                display: table;
                width: 100%;
                border-collapse: collapse;
            }

            .row {
                display: table-row;
            }

            .cell {
                display: table-cell;
                padding: 6px 10px;
                vertical-align: top;
                width: 50%;
            }

            .label {
                font-weight: bold;
                color: #1e3a8a;
            }

            .value {
                color: #4b5563;
            }

            .cases-grid {
                display: table;
                width: 100%;
                margin-top: 10px;
            }

            .case-row {
                display: table-row;
            }

            .case-cell {
                display: table-cell;
                padding: 5px 10px;
                border-bottom: 1px solid #e5e7eb;
                vertical-align: middle;
            }

            .case-title {
                font-weight: bold;
                color: #1e3a8a;
            }

            .files-grid {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 10px;
            }

            .file-item {
                width: 150px;
                height: 150px;
                border: 1px solid #ccc;
                overflow: hidden;
                text-align: center;
            }

            .page-break {
                page-break-before: auto;
            }

            .files-container {
                page-break-inside: avoid;
            }

            header {
                position: fixed;
                top: -80px;
                left: 0;
                right: 0;
                height: 60px;
                text-align: center;
                font-size: 14px;
                line-height: 60px;
                font-weight: bold;
                color: #1e3a8a;
            }

            footer {
                position: fixed;
                bottom: -50px;
                left: 0;
                right: 0;
                height: 40px;
                text-align: center;
                border-top: 1px solid #d1d5db;
                font-size: 12px;
                line-height: 40px;
                color: #6b7280;
            }

            footer .pagenum:before {
                content: counter(page);
            }

            .status-badge {
                display: inline-block;
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 11px;
                font-weight: bold;
            }

            .status-pending {
                background-color: #fef3c7;
                color: #92400e;
            }

            .status-approved {
                background-color: #d1fae5;
                color: #065f46;
            }

            .status-rejected {
                background-color: #fee2e2;
                color: #991b1b;
            }
        </style>
    </head>

    <body>
        <!-- Fixed Header -->
        <header>
            <table width="100%"
                   style="margin: 0 auto; text-align: center;">
                <tr>
                    <td style="text-align: center; vertical-align: middle;">
                        <img src="{{ public_path('assets/logo.png') }}"
                             alt="Logo"
                             style="height:40px; display:inline-block; vertical-align:middle;">
                        <span
                              style="font-size:16px; font-weight:bold; color:#1e3a8a; vertical-align:middle; margin-left:12px;">
                            {{ config('app.name') }} | Return Information: {{ $return->type?->name }}
                            ({{ $return->started_at->format('M Y') }} - {{ $return->ended_at->format('M Y') }})
                        </span>
                    </td>
                </tr>
            </table>
        </header>

        <!-- Fixed Footer -->
        <footer>
            Page <span class="pagenum"></span>
        </footer>

        <div class="main-content">
            <!-- Part A Card -->
            <div class="card">
                <h3>Part A</h3>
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
                    <div class="row">
                        <div class="cell">
                            <h5>Remand Applications Brought Forward</h5>
                            <p class="value">{{ $return->remand_applications }}</p>
                        </div>
                        <div class="cell">
                            <h5>DPP Cases Brought Forward</h5>
                            <p class="value">{{ $return->dpp_cases }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell">
                            <h5>Private Complaints Brought Forward</h5>
                            <p class="value">{{ $return->private_complaints }}</p>
                        </div>
                        <div class="cell">
                            <h5>Criminal Cases Brought Forward</h5>
                            <p class="value">{{ $return->criminal_cases }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Part B Card -->
            <div class="card">
                <h3>Part B</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell">
                            <h5>Cases/Applications Brought Forward</h5>
                            <p class="value">{{ $return->cases_forwarded }}</p>
                        </div>
                        <div class="cell">
                            <h5>Cases Disposed During Quarter</h5>
                            <p class="value">{{ $return->cases_disposed }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell">
                            <h5>Bail Applications Disposed During Quarter</h5>
                            <p class="value">{{ $return->bail_applications }}</p>
                        </div>
                        <div class="cell">
                            <h5>Status</h5>
                            <p class="status-badge status-{{ $return->status }}">
                                {{ str($return->status)->replace('_', ' ')->title() }}
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell">
                            <h5>Disposed Old DPP Cases</h5>
                            <p class="value">{{ $return->d_old_dpp_cases }}</p>
                        </div>
                        <div class="cell">
                            <h5>Disposed Remand Applications</h5>
                            <p class="value">{{ $return->d_remand_applications }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell">
                            <h5>Disposed Private Complaints</h5>
                            <p class="value">{{ $return->d_private_complaints }}</p>
                        </div>
                        <div class="cell">
                            <h5>Disposed Criminal Cases</h5>
                            <p class="value">{{ $return->d_criminal_cases }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cases Information -->
            @if ($return->cases->isNotEmpty())
                <!-- Cases Brought Over from Previous Quarter -->
                @php $broughtOverCases = $return->cases->filter(fn($case) => $case->pivot->additional == 'broughtOver') @endphp
                @if ($broughtOverCases->isNotEmpty())
                    <div class="card">
                        <h3>Cases Brought Over from Previous Quarter</h3>
                        <div class="cases-grid">
                            @foreach ($broughtOverCases as $case)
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

                <!-- Cases from Current Quarter -->
                @php $currentQuarterCases = $return->cases->filter(fn($case) => $case->pivot->additional == 'currentQuarter') @endphp
                @if ($currentQuarterCases->isNotEmpty())
                    <div class="card">
                        <h3>Cases from Current Quarter</h3>
                        <div class="cases-grid">
                            @foreach ($currentQuarterCases as $case)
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

                <!-- Criminal Cases Disposed Within the Quarter -->
                @php $disposedCases = $return->cases->filter(fn($case) => $case->pivot->additional == 'disposed') @endphp
                @if ($disposedCases->isNotEmpty())
                    <div class="card">
                        <h3>Criminal Cases Disposed Within the Quarter</h3>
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
                <!-- Court Cases Brought Over from Previous Quarter -->
                @php $broughtOverCourtCases = $return->courtCases->filter(fn($case) => $case->pivot->additional == 'broughtOver') @endphp
                @if ($broughtOverCourtCases->isNotEmpty())
                    <div class="card">
                        <h3>Court Cases Brought Over from Previous Quarter</h3>
                        <div class="cases-grid">
                            @foreach ($broughtOverCourtCases as $case)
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

                <!-- Court Cases from Current Quarter -->
                @php $currentQuarterCourtCases = $return->courtCases->filter(fn($case) => $case->pivot->additional == 'currentQuarter') @endphp
                @if ($currentQuarterCourtCases->isNotEmpty())
                    <div class="card">
                        <h3>Court Cases from Current Quarter</h3>
                        <div class="cases-grid">
                            @foreach ($currentQuarterCourtCases as $case)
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

                <!-- Court Criminal Cases Disposed Within the Quarter -->
                @php $disposedCourtCases = $return->courtCases->filter(fn($case) => $case->pivot->additional == 'disposed') @endphp
                @if ($disposedCourtCases->isNotEmpty())
                    <div class="card">
                        <h3>Court Criminal Cases Disposed Within the Quarter</h3>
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
