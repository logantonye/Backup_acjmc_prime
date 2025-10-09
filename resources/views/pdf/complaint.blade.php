<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Complaint Detail</title>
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

            /* Parties section */
            .parties-section {
                margin-top: 15px;
            }

            .parties-grid {
                display: table;
                width: 100%;
                margin-top: 10px;
                border-collapse: collapse;
                table-layout: fixed;
            }

            .party-row {
                display: table-row;
            }

            .party-cell {
                display: table-cell;
                padding: 5px 8px;
                border-bottom: 1px solid #e5e7eb;
                vertical-align: middle;
                width: 16.66%;
                /* 6 columns = 100/6 */
                font-size: 10px;
                word-wrap: break-word;
            }

            .party-cell.label {
                background-color: #f9fafb;
                font-weight: bold;
                color: #1e3a8a;
                border-bottom: 2px solid #d1d5db;
            }

            .party-name {
                font-weight: bold;
                color: #1e3a8a;
            }

            /* Party images */
            .party-images {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 10px;
            }

            .party-image {
                width: 80px;
                height: 80px;
                border: 1px solid #ccc;
                overflow: hidden;
                text-align: center;
            }

            .party-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .party-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 100%;
                background-color: #f3f4f6;
                font-size: 18px;
                font-weight: bold;
                color: #9ca3af;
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
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .file-item img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .file-placeholder {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 100%;
                background-color: #f3f4f6;
                padding: 10px;
                box-sizing: border-box;
            }

            /* File type specific styling */
            .file-type-icon {
                font-size: 14px;
                font-weight: bold;
                color: #1e3a8a;
                margin-bottom: 5px;
            }

            .file-name {
                font-size: 10px;
                color: #374151;
                word-wrap: break-word;
                line-height: 1.2;
                max-height: 40px;
                overflow: hidden;
            }

            .file-size {
                font-size: 9px;
                color: #6b7280;
                margin-top: 5px;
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

            /* No files message */
            .no-files {
                background-color: #f9fafb;
                border: 1px solid #e5e7eb;
                border-radius: 6px;
                padding: 20px;
                text-align: center;
                color: #1e3a8a;
                font-weight: 600;
            }
        </style>
    </head>

    <body>

        <!-- Fixed Header -->
        <header>
            <div style="display:flex;align-items:center;justify-content:center;gap:12px;">
            </div>
            <table width="100%"
                   style="margin: 0 auto; text-align: center;">
                <tr>
                    <td style="text-align: center; vertical-align: middle;">
                        <img src="{{ public_path('assets/logo.png') }}"
                             alt="Logo"
                             style="height:40px; display:inline-block; vertical-align:middle;">
                        <span
                              style="font-size:16px; font-weight:bold; color:#1e3a8a; vertical-align:middle; margin-left:12px;">
                            {{ config('app.name') }} | Complaint Information: {{ $complaint->title }}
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
            <!-- General Details Card -->
            <div class="card">
                <h3>General Details</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell label">Complaint Title</div>
                        <div class="cell value">{{ $complaint->title }}</div>
                    </div>
                    {{-- <div class="row">
                        <div class="cell label">Complaint ID</div>
                        <div class="cell value">{{ $complaint->id }}</div>
                    </div> --}}
                    <div class="row">
                        <div class="cell label">Court Information</div>
                        <div class="cell value">{{ $complaint->court_information ?? 'Not specified' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Court Number</div>
                        <div class="cell value">{{ $complaint->court_number ?? 'Not specified' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Charge Number</div>
                        <div class="cell value">{{ $complaint->charge_number ?? 'Not specified' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Court Location</div>
                        <div class="cell value">{{ $complaint->court_location ?? 'Not specified' }}</div>
                    </div>
                </div>
            </div>

            <!-- Complaint Information Card -->
            <div class="card">
                <h3>Complaint Information</h3>
                <div class="two-column">
                    <div class="column-left">
                        <div class="grid">
                            <div class="row">
                                <div class="cell label">Crime Registration Number</div>
                                <div class="cell value">{{ $complaint->crime_number ?? 'Not assigned' }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Alleged Offence</div>
                                <div class="cell value">
                                    {{ implode(', ', $complaint->offences->pluck('name')->toArray()) ?: 'Not specified' }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="cell label">Complaint Status</div>
                                <div class="cell value">{{ $complaint->status->name }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Date Opened</div>
                                <div class="cell value">{{ $complaint->created_at->format('F jS, Y') }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Date of Incident</div>
                                <div class="cell value">
                                    {{ $complaint->complaint_at?->format('F jS, Y') ??
                                        'Not
                                                                                                                                                                                                                                                                                                                                                                    specified' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="column-right">
                        <div class="grid">
                            <div class="row">
                                <div class="cell label">Scene of Crime</div>
                                <div class="cell value">{{ $complaint->location ?? 'Not specified' }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Assigned Department</div>
                                <div class="cell value">{{ $complaint->department ?? 'Not assigned' }}</div>
                            </div>
                            {{-- <div class="row">
                            <div class="cell label">Investigation Officer(s)</div>
                            <div class="cell value">{{ implode(', ', $complaint->officers->pluck('name')->toArray()) ?:
                                'Not assigned' }}</div>
                        </div> --}}
                            <div class="row">
                                <div class="cell label">Created By</div>
                                <div class="cell value">{{ $complaint->creator->fullname() }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Created At</div>
                                <div class="cell value">{{ $complaint->created_at?->format('F jS, Y g:i A') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Parties Involved Card -->
            <div class="card">
                <h3>Parties Involved</h3>

                <!-- Suspects Section -->
                <div class="parties-section">
                    <h5>Suspect(s)</h5>
                    @if ($complaint->suspects->isNotEmpty())
                        <div class="parties-grid">
                            <div class="party-row">
                                <div class="party-cell label">Name</div>
                                <div class="party-cell label">Gender</div>
                                <div class="party-cell label">Phone</div>
                                <div class="party-cell label">Status</div>
                            </div>
                            @foreach ($complaint->suspects as $suspect)
                                <div class="party-row">
                                    <div class="party-cell party-name">{{ $suspect->fullName() }}</div>
                                    <div class="party-cell value">{{ $suspect->gender ?? 'Not specified' }}</div>
                                    <div class="party-cell value">{{ $suspect->phone ?? 'Not specified' }}</div>
                                    <div class="party-cell value">{{ $suspect->status->name ?? 'Not specified' }}</div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Suspect Images -->
                        <div class="party-images">
                            @foreach ($complaint->suspects as $suspect)
                                <div class="party-image">
                                    @if ($suspect->images->isNotEmpty())
                                        <img src="{{ public_path('storage/' . $suspect->images->first()->path) }}"
                                             alt="{{ $suspect->fullName() }}"
                                             width="80"
                                             height="80">
                                    @else
                                        <div class="party-placeholder">
                                            {{ strtoupper(substr($suspect->fullName() ?? '', 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="value">No suspects found.</p>
                    @endif
                </div>

                <!-- Witnesses Section -->
                <div class="parties-section">
                    <h5>Witness(es)</h5>
                    @if ($complaint->witnesses->isNotEmpty())
                        <div class="parties-grid">
                            <div class="party-row">
                                <div class="party-cell label">Name</div>
                                <div class="party-cell label">Gender</div>
                                <div class="party-cell label">Phone</div>
                                <div class="party-cell label">Email</div>
                                <div class="party-cell label">State</div>
                                <div class="party-cell label">Nationality</div>
                            </div>
                            @foreach ($complaint->witnesses as $witness)
                                <div class="party-row">
                                    <div class="party-cell party-name">{{ $witness->fullName() }}</div>
                                    <div class="party-cell value">{{ $witness->gender ?? 'Not specified' }}</div>
                                    <div class="party-cell value">{{ $witness->phone ?? 'Not specified' }}</div>
                                    <div class="party-cell value">{{ $witness->email ?? 'Not specified' }}</div>
                                    <div class="party-cell value">{{ $witness->state ?? 'Not specified' }}</div>
                                    <div class="party-cell value">{{ $witness->nationality ?? 'Not specified' }}</div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Witness Images -->
                        <div class="party-images">
                            @foreach ($complaint->witnesses as $witness)
                                <div class="party-image">
                                    @if ($witness->image)
                                        <img src="{{ public_path('storage/' . $witness->image->path) }}"
                                             alt="{{ $witness->fullName() }}"
                                             width="80"
                                             height="80">
                                    @else
                                        <div class="party-placeholder">
                                            {{ strtoupper(substr($witness->fullName() ?? '', 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="value">No witnesses found.</p>
                    @endif
                </div>

                <!-- Victims Section -->
                <div class="parties-section">
                    <h5>Victim(s)</h5>
                    @if ($complaint->victims->isNotEmpty())
                        <div class="parties-grid">
                            <div class="party-row">
                                <div class="party-cell label">Name</div>
                                <div class="party-cell label">Gender</div>
                                <div class="party-cell label">Phone</div>
                                <div class="party-cell label">Email</div>
                                <div class="party-cell label">State</div>
                                <div class="party-cell label">Nationality</div>
                            </div>
                            @foreach ($complaint->victims as $victim)
                                <div class="party-row">
                                    <div class="party-cell party-name">{{ $victim->fullName() }}</div>
                                    <div class="party-cell value">{{ $victim->gender ?? 'Not specified' }}</div>
                                    <div class="party-cell value">{{ $victim->phone ?? 'Not specified' }}</div>
                                    <div class="party-cell value">{{ $victim->email ?? 'Not specified' }}</div>
                                    <div class="party-cell value">{{ $victim->state ?? 'Not specified' }}</div>
                                    <div class="party-cell value">{{ $victim->nationality ?? 'Not specified' }}</div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Victim Images -->
                        <div class="party-images">
                            @foreach ($complaint->victims as $victim)
                                <div class="party-image">
                                    @if ($victim->image)
                                        <img src="{{ public_path('storage/' . $victim->image->path) }}"
                                             alt="{{ $victim->fullName() }}"
                                             width="80"
                                             height="80">
                                    @else
                                        <div class="party-placeholder">
                                            {{ strtoupper(substr($victim->fullName() ?? '', 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="value">No victims found.</p>
                    @endif
                </div>
            </div>

            <!-- Files Relating to Complaint -->
            @if ($complaint->files && $complaint->files->isNotEmpty())
                <div class="card files-container">
                    <h3>Files Relating to Complaint</h3>
                    <div class="files-grid">
                        @foreach ($complaint->files as $file)
                            <div class="file-item">
                                @if (str_starts_with($file->mime_type ?? '', 'image/'))
                                    {{-- Display image --}}
                                    <img src="{{ public_path('storage/' . $file->path) }}"
                                         alt="Complaint File"
                                         width="150"
                                         height="150">
                                @else
                                    {{-- Display file type icon and info --}}
                                    <div class="file-placeholder">
                                        @php
                                            $extension = strtoupper(pathinfo($file->original_name, PATHINFO_EXTENSION));
                                            $fileSize = $file->size
                                                ? round($file->size / 1024) . ' KB'
                                                : 'Unknown size';
                                        @endphp

                                        <div
                                             style="font-size: 16px; font-weight: bold; color: #1e3a8a; margin-bottom: 5px;">
                                            {{ $extension ?: 'FILE' }}
                                        </div>

                                        <div style="font-size: 10px; word-wrap: break-word; line-height: 1.2;">
                                            {{ $file->original_name }}
                                        </div>

                                        <div style="font-size: 9px; color: #6b7280; margin-top: 5px;">
                                            {{ $fileSize }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="card">
                    <h3>Files Relating to Complaint</h3>
                    <div class="no-files">
                        No Files Relating to Complaint
                    </div>
                </div>
            @endif
        </div>

        <!-- Complaint Summary - Separate Page -->
        <div class="card description-page">
            <h3>Complaint Summary</h3>
            <div class="grid">
                <div class="row">
                    <div class="cell value full-width description-content">
                        {{ $complaint->description }}
                    </div>
                </div>
            </div>
        </div>

    </body>

</html>
