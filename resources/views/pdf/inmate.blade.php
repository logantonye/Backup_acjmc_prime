<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Inmate Detail</title>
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

            /* Main image */
            .image-main {
                width: 200px;
                height: 250px;
                border: 1px solid #ccc;
                margin-bottom: 10px;
                text-align: center;
                overflow: hidden;
            }

            .image-main img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                margin: auto;
            }

            /* Page break helper */
            .page-break {
                page-break-before: auto;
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

            /* For the initials fallback */
            .initials-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 100%;
                background-color: #f3f4f6;
                font-size: 48px;
                font-weight: bold;
                color: #9ca3af;
            }

            /* Badge styling for offences */
            .offence-badge {
                display: inline-block;
                background-color: #f3f4f6;
                color: #4b5563;
                padding: 4px 8px;
                margin: 2px;
                border-radius: 12px;
                font-size: 11px;
            }

            .offences-container {
                line-height: 1.6;
            }
        </style>
    </head>

    <body>

        <!-- Fixed Header -->
        <header>
            <div style="display:flex;align-items:center;justify-content:center;gap:12px;">
                <img src="{{ public_path('assets/logo.png') }}"
                     alt="Logo"
                     style="height:40px;vertical-align:middle;">
                <span>{{ config('app.name') }} | Inmate Information: {{ $inmate->name }}</span>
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
                            {{ config('app.name') }} | Inmate Information: {{ $inmate->name }}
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
            <!-- Personal Details Card -->
            <div class="card">
                <h3>Personal Details</h3>
                <div style="display: table; width: 100%;">
                    <!-- Image of Inmate -->
                    <div style="display: table-cell; width: 35%; vertical-align: top;">
                        <h5>Image of Inmate</h5>
                        @if ($inmate->image)
                            <div class="image-main">
                                <img src="{{ public_path('storage/' . $inmate->image->path) }}"
                                     alt="Inmate Photo"
                                     style="max-width: 100%; max-height: 100%;">
                            </div>
                        @else
                            <div class="image-main">
                                <div class="initials-placeholder">
                                    {{ $inmate->initials() }}
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div style="display: table-cell; width: 65%; vertical-align: top;">
                        <div class="grid">
                            <div class="row">
                                <div class="cell label">Full Name</div>
                                <div class="cell value">{{ $inmate->name }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Custody Number</div>
                                <div class="cell value">{{ $inmate->custody_number }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Gender</div>
                                <div class="cell value">{{ Str::title($inmate->gender ?? 'N/A') }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Marital Status</div>
                                <div class="cell value">{{ Str::title($inmate->marital_status ?? 'N/A') }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Phone/Email</div>
                                <div class="cell value">{{ $inmate->phone_email ?? 'N/A' }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Contact Address</div>
                                <div class="cell value">{{ $inmate->contact_address ?? 'N/A' }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Residential Address</div>
                                <div class="cell value">{{ $inmate->residential_address ?? 'N/A' }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Residential LGA</div>
                                <div class="cell value">{{ $inmate->residential_lga ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Next of Kin Details -->
            <div class="card">
                <h3>Next of Kin Information</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell label">Kin Name</div>
                        <div class="cell value">{{ $inmate->kin_name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Kin Address</div>
                        <div class="cell value">{{ $inmate->kin_address ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Kin Phone/Email</div>
                        <div class="cell value">{{ $inmate->kin_phone_email ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Relationship</div>
                        <div class="cell value">{{ $inmate->kin_relationship ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- Case Information -->
            <div class="card">
                <h3>Case Information</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell label">Court Name</div>
                        <div class="cell value">
                            @if ($inmate->court && $inmate->court->profile)
                                {{ Str::of($inmate->court->profileable_type)->explode('\\')->last() }} -
                                {{ $inmate->court->profile->fullName() }}
                            @else
                                N/A
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell label">Charge Number</div>
                        <div class="cell value">{{ $inmate->charge_number ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Judge/Magistrate</div>
                        <div class="cell value">{{ $inmate->judge_magistrate ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Section of Law</div>
                        <div class="cell value">{{ $inmate->section_of_law ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Sentence</div>
                        <div class="cell value">{{ $inmate->sentence ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Prosecuting Agency</div>
                        <div class="cell value">{{ $inmate->prosecuting_agency ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Judicial Division</div>
                        <div class="cell value">{{ $inmate->judicial_division ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- Status Information -->
            <div class="card">
                <h3>Status Information</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell label">Custody Category</div>
                        <div class="cell value">{{ $inmate->category->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Current Status</div>
                        <div class="cell value">{{ $inmate->status->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Date of Admission</div>
                        <div class="cell value">{{ $inmate->admitted_at?->format('F jS, Y') ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Date of Release</div>
                        <div class="cell value">{{ $inmate->released_at?->format('F jS, Y') ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Remarks</div>
                        <div class="cell value">{{ strip_tags($inmate->remark ?? 'N/A') }}</div>
                    </div>
                </div>
            </div>

            <!-- Offences -->
            @if ($inmate->offences && $inmate->offences->count() > 0)
                <div class="card">
                    <h3>Offences</h3>
                    <div class="offences-container">
                        @foreach ($inmate->offences as $offence)
                            <span class="offence-badge">{{ $offence->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </body>

</html>
