<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Report Detail</title>
        <style>
            @page {
                margin: 100px 30px 70px 30px;
                /* top, right, bottom, left */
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
                /* pushes content below header */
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

            /* Description special handling */
            .description {
                padding: 10px 0;
                line-height: 1.6;
                text-align: justify;
                text-justify: inter-word;
            }

            /* Dedicated description page */
            .description-page {
                page-break-before: always;
                min-height: 500px;
            }

            .description-content {
                font-size: 13px;
                line-height: 1.8;
                text-align: justify;
                color: #374151;
                padding: 20px 0;
            }

            /* Suspects section */
            .suspects-grid {
                display: table;
                width: 100%;
                margin-top: 10px;
            }

            .suspect-row {
                display: table-row;
            }

            .suspect-cell {
                display: table-cell;
                padding: 5px 10px;
                border-bottom: 1px solid #e5e7eb;
                vertical-align: middle;
            }

            .suspect-name {
                font-weight: bold;
                color: #1e3a8a;
            }

            /* Files/Images section */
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

            .file-item img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .file-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 100%;
                background-color: #f3f4f6;
                font-size: 12px;
                color: #9ca3af;
            }

            /* Page break helper */
            .page-break {
                page-break-before: auto;
            }

            /* Better page break control for files */
            .files-container {
                page-break-inside: avoid;
            }

            /* Header & Footer */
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

            /* Full width cells for longer content */
            .full-width {
                width: 100%;
            }

            /* Two-column layout for better space usage */
            .two-column {
                display: table;
                width: 100%;
            }

            .column-left {
                display: table-cell;
                width: 50%;
                vertical-align: top;
                padding-right: 10px;
            }

            .column-right {
                display: table-cell;
                width: 50%;
                vertical-align: top;
                padding-left: 10px;
            }
        </style>
    </head>

    <body>

        <!-- Fixed Header -->
        <header>
            Report Information: {{ $report->title }}
        </header>

        <!-- Fixed Footer -->
        <footer>
            Page <span class="pagenum"></span>
        </footer>

        <div class="main-content">
            <!-- General Details Card -->
            <div class="card">
                <h3>General Details</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell label">Report Title</div>
                        <div class="cell value">{{ $report->title }}</div>
                    </div>
                </div>
            </div>

            <!-- Report Information Card -->
            <div class="card">
                <h3>Report Information</h3>
                <div class="two-column">
                    <div class="column-left">
                        <div class="grid">
                            <div class="row">
                                <div class="cell label">Report ID</div>
                                <div class="cell value">{{ $report->id }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Report Type</div>
                                <div class="cell value">{{ $report->type->name }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Status</div>
                                <div class="cell value">{{ str($report->status)->replace('_', ' ')->title() }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Date Opened</div>
                                <div class="cell value">{{ $report->updated_at?->format('F jS, Y') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="column-right">
                        <div class="grid">
                            <div class="row">
                                <div class="cell label">Period Start</div>
                                <div class="cell value">{{ $report->stated_at?->format('F jS, Y') ?? 'Not specified' }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="cell label">Period End</div>
                                <div class="cell value">{{ $report->ended_at?->format('F jS, Y') ?? 'Not specified' }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="cell label">Created By</div>
                                <div class="cell value">{{ $report->reportable->fullName() }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Created At</div>
                                <div class="cell value">{{ $report->created_at?->format('F jS, Y g:i A') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Linked Suspects Card -->
            <div class="card">
                <h3>Linked Suspects</h3>
                @if ($report->suspects->isNotEmpty())
                    <div class="suspects-grid">
                        <div class="suspect-row">
                            <div class="suspect-cell label">Name</div>
                            <div class="suspect-cell label">Gender</div>
                            <div class="suspect-cell label">Phone</div>
                            <div class="suspect-cell label">Status</div>
                        </div>
                        @foreach ($report->suspects as $suspect)
                            <div class="suspect-row">
                                <div class="suspect-cell suspect-name">{{ $suspect->fullName() }}</div>
                                <div class="suspect-cell value">{{ $suspect->gender ?? 'Not specified' }}</div>
                                <div class="suspect-cell value">{{ $suspect->phone ?? 'Not specified' }}</div>
                                <div class="suspect-cell value">{{ $suspect->status->name ?? 'Not specified' }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="value">No linked suspects.</p>
                @endif
            </div>

            {{-- <!-- Files Relating to Report -->
            @if ($report->files->isNotEmpty())
                <div class="card files-container">
                    <h3>Files Relating to Report</h3>
                    <div class="files-grid">
                        @foreach ($report->files as $file)
                            <div class="file-item">
                                <img src="{{ public_path('storage/' . $file->path) }}"
                                     alt="Report File"
                                     width="150"
                                     height="150">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif --}}

            <!-- Additional Information Card (if needed) -->
            @if ($report->additional_info ?? false)
                <div class="card">
                    <h3>Additional Information</h3>
                    <div class="grid">
                        <div class="row">
                            <div class="cell value full-width description">
                                {{ $report->additional_info }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Report Summary - Separate Page -->
        <div class="card description-page">
            <h3>Summary of Report</h3>
            <div class="grid">
                <div class="row">
                    <div class="cell value full-width description-content">
                        {{ $report->description }}
                    </div>
                </div>
            </div>
        </div>

    </body>

</html>
