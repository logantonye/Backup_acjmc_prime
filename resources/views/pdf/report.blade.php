<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Report Detail</title>
        <link rel="stylesheet"
              href="{{ public_path('pdf/pdf.css') }}">
    </head>

    <body>
        <header>
            <table class="pdf-header-table">
                <tr>
                    <td class="pdf-header-cell">
                        <img src="{{ public_path('assets/logo.png') }}"
                             alt="Logo"
                             class="pdf-header-logo">
                        <div class="pdf-header-text">
                            <span class="pdf-header-app">{{ config('app.name') }}</span>
                            <span class="pdf-header-title">Report Information</span>
                            <span class="pdf-header-meta">{{ $report->title ?? 'N/A' }}</span>
                        </div>
                    </td>
                </tr>
            </table>
        </header>

        <footer>
            Page <span class="pagenum"></span>
        </footer>

        @php
            $reportCreator = 'N/A';

            if ($report->reportable) {
                $creatorName = null;

                if (method_exists($report->reportable, 'fullName')) {
                    $creatorName = trim($report->reportable->fullName());
                }

                if (!filled($creatorName) && isset($report->reportable->name)) {
                    $creatorName = $report->reportable->name;
                }

                if (!filled($creatorName) && isset($report->reportable->title)) {
                    $creatorName = $report->reportable->title;
                }

                if (filled($creatorName)) {
                    $reportCreator = $creatorName;
                }
            }

            $formattedStatus = $report->status ? str($report->status)->replace('_', ' ')->title() : 'N/A';
        @endphp

        <div class="main-content">
            <div class="card">
                <h3>Report Information</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell label">Report Title</div>
                        <div class="cell value">{{ $report->title ?? 'N/A' }}</div>
                    </div>
                    {{-- <div class="row">
                        <div class="cell label">Report ID</div>
                        <div class="cell value">{{ $report->id ?? 'N/A' }}</div>
                    </div> --}}
                    <div class="row">
                        <div class="cell label">Report Type</div>
                        <div class="cell value">{{ $report->type->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Status</div>
                        <div class="cell value">{{ $formattedStatus }}</div>
                    </div>
                    {{-- <div class="row">
                        <div class="cell label">Date Opened</div>
                        <div class="cell value">
                            {{ $report->created_at?->format('F jS, Y') ?? 'N/A' }}</div>
                    </div> --}}
                    <div class="row">
                        <div class="cell label">Period Start</div>
                        <div class="cell value">
                            {{ $report->started_at?->format('F jS, Y') ?? 'Not specified' }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell label">Period End</div>
                        <div class="cell value">
                            {{ $report->ended_at?->format('F jS, Y') ?? 'Not specified' }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell label">Created By</div>
                        <div class="cell value">{{ $reportCreator }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Created At</div>
                        <div class="cell value">
                            {{ $report->created_at?->format('F jS, Y g:i A') ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Last Updated</div>
                        <div class="cell value">
                            {{ $report->updated_at?->format('F jS, Y g:i A') ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            @if ($report->suspects->isNotEmpty())
                <div class="card">
                    <h3>Linked Suspects</h3>
                    <div class="suspects-grid">
                        <div class="suspect-row">
                            <div class="suspect-cell label">Name</div>
                            <div class="suspect-cell label">Gender</div>
                            <div class="suspect-cell label">Phone</div>
                            <div class="suspect-cell label">Status</div>
                        </div>
                        @foreach ($report->suspects as $suspect)
                            @php
                                $suspectName = trim($suspect->fullName());

                                if ($suspectName === '' && $suspect->profile) {
                                    $profileHasFullName = method_exists($suspect->profile, 'fullName');
                                    $suspectName = $profileHasFullName
                                        ? trim($suspect->profile->fullName())
                                        : $suspect->profile->name ?? '';
                                }

                                $suspectName = $suspectName !== '' ? $suspectName : 'N/A';
                            @endphp
                            <div class="suspect-row">
                                <div class="suspect-cell suspect-name">{{ $suspectName }}
                                </div>
                                <div class="suspect-cell value">
                                    {{ $suspect->gender ?? 'Not specified' }}</div>
                                <div class="suspect-cell value">
                                    {{ $suspect->phone ?? 'Not specified' }}</div>
                                <div class="suspect-cell value">
                                    {{ $suspect->status?->name ?? 'Not specified' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($report->convicts->isNotEmpty())
                <div class="card">
                    <h3>Linked Convicts</h3>
                    <div class="suspects-grid">
                        <div class="suspect-row">
                            <div class="suspect-cell label">Name</div>
                            <div class="suspect-cell label">Gender</div>
                            <div class="suspect-cell label">Phone</div>
                            <div class="suspect-cell label">Category</div>
                        </div>
                        @foreach ($report->convicts as $convict)
                            @php
                                $convictName = trim($convict->fullName());
                                $convictName = $convictName !== '' ? $convictName : 'N/A';
                            @endphp
                            <div class="suspect-row">
                                <div class="suspect-cell suspect-name">{{ $convictName }}
                                </div>
                                <div class="suspect-cell value">
                                    {{ $convict->gender ?? 'Not specified' }}</div>
                                <div class="suspect-cell value">
                                    {{ $convict->phone_number ?? 'Not specified' }}</div>
                                <div class="suspect-cell value">
                                    {{ $convict->category?->name ?? 'Not specified' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($report->nonCustodialConvicts->isNotEmpty())
                <div class="card">
                    <h3>Linked Non-Custodial Convicts</h3>
                    <div class="suspects-grid">
                        <div class="suspect-row">
                            <div class="suspect-cell label">Name</div>
                            <div class="suspect-cell label">Gender</div>
                            <div class="suspect-cell label">Contact</div>
                            <div class="suspect-cell label">Category</div>
                        </div>
                        @foreach ($report->nonCustodialConvicts as $convict)
                            @php
                                $convictName = trim($convict->fullName());
                                $convictName = $convictName !== '' ? $convictName : 'N/A';
                            @endphp
                            <div class="suspect-row">
                                <div class="suspect-cell suspect-name">{{ $convictName }}
                                </div>
                                <div class="suspect-cell value">
                                    {{ $convict->gender ?? 'Not specified' }}</div>
                                <div class="suspect-cell value">
                                    {{ $convict->phone_email ?? 'Not specified' }}</div>
                                <div class="suspect-cell value">
                                    {{ $convict->category?->name ?? 'Not specified' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($report->inmates->isNotEmpty())
                <div class="card">
                    <h3>Linked Inmates</h3>
                    <div class="suspects-grid">
                        <div class="suspect-row">
                            <div class="suspect-cell label">Name</div>
                            <div class="suspect-cell label">Gender</div>
                            <div class="suspect-cell label">Contact</div>
                            <div class="suspect-cell label">Category</div>
                        </div>
                        @foreach ($report->inmates as $inmate)
                            @php
                                $inmateName = trim($inmate->name ?? '');
                                $inmateName = $inmateName !== '' ? $inmateName : 'N/A';
                            @endphp
                            <div class="suspect-row">
                                <div class="suspect-cell suspect-name">{{ $inmateName }}
                                </div>
                                <div class="suspect-cell value">
                                    {{ $inmate->gender ?? 'Not specified' }}</div>
                                <div class="suspect-cell value">
                                    {{ $inmate->phone_email ?? 'Not specified' }}</div>
                                <div class="suspect-cell value">
                                    {{ $inmate->category?->name ?? 'Not specified' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (filled($report->additional_info))
                <div class="card">
                    <h3>Additional Information</h3>
                    <div class="grid">
                        <div class="row">
                            <div class="cell value full-width description">
                                {{ $report->additional_info }}</div>
                        </div>
                    </div>
                </div>
            @endif

            @if (filled($report->description))
                <div class="card description-page">
                    <h3>Summary of Report</h3>
                    <div class="grid">
                        <div class="row">
                            <div class="cell value full-width description-content">
                                {{ $report->description }}</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

    </body>

</html>
