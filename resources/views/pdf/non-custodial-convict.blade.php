<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Non-Custodial Convict Detail</title>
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
                            <span class="pdf-header-title">Non-Custodial Convict Information</span>
                            <span class="pdf-header-meta">{{ $convict->name }}</span>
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
            <!-- Personal Details Card -->
            <div class="card">
                <h3>Personal Details</h3>
                <div style="display: table; width: 100%;">
                    <!-- Image of Convict -->
                    <div style="display: table-cell; width: 35%; vertical-align: top;">
                        <h5>Image of Convict</h5>
                        @if ($convict->image)
                            <div class="image-main">
                                <img src="{{ public_path('storage/' . $convict->image->path) }}"
                                     alt="Convict Photo"
                                     style="max-width: 100%; max-height: 100%;">
                            </div>
                        @else
                            <div class="image-main">
                                <div class="initials-placeholder">
                                    {{ strtoupper(substr($convict->name, 0, 1)) }}
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div style="display: table-cell; width: 65%; vertical-align: top;">
                        <div class="grid">
                            <div class="row">
                                <div class="cell label">Full Name</div>
                                <div class="cell value">{{ $convict->name }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Custody Number</div>
                                <div class="cell value">{{ $convict->custody_number }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Gender</div>
                                <div class="cell value">{{ Str::title($convict->gender ?? 'N/A') }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Marital Status</div>
                                <div class="cell value">{{ Str::title($convict->marital_status ?? 'N/A') }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Phone/Email</div>
                                <div class="cell value">{{ $convict->phone_email ?? 'N/A' }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Contact Address</div>
                                <div class="cell value">{{ $convict->contact_address ?? 'N/A' }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Residential Address</div>
                                <div class="cell value">{{ $convict->residential_address ?? 'N/A' }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Residential LGA</div>
                                <div class="cell value">{{ $convict->residential_lga ?? 'N/A' }}</div>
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
                        <div class="cell value">{{ $convict->kin_name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Kin Address</div>
                        <div class="cell value">{{ $convict->kin_address ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Kin Phone/Email</div>
                        <div class="cell value">{{ $convict->kin_phone_email ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Relationship</div>
                        <div class="cell value">{{ $convict->kin_relationship ?? 'N/A' }}</div>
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
                            @if ($convict->court && $convict->court->profile)
                                {{ Str::of($convict->court->profileable_type)->explode('\\')->last() }} -
                                {{ $convict->court->profile->fullName() }}
                            @else
                                N/A
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell label">Charge Number</div>
                        <div class="cell value">{{ $convict->charge_number ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Judge/Magistrate</div>
                        <div class="cell value">{{ $convict->judge_magistrate ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Section of the Law</div>
                        <div class="cell value">{{ $convict->section_of_law ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Sentence</div>
                        <div class="cell value">{{ $convict->sentence ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Prosecuting Agency</div>
                        <div class="cell value">{{ $convict->prosecuting_agency ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Judicial Division</div>
                        <div class="cell value">{{ $convict->judicial_division ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- Status Information -->
            <div class="card">
                <h3>Conviction Status</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell label">Conviction Category</div>
                        <div class="cell value">{{ $convict->category->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Current Status</div>
                        <div class="cell value">{{ $convict->status->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Date of Admission</div>
                        <div class="cell value">{{ $convict->admitted_at?->format('F jS, Y') ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Date of Release</div>
                        <div class="cell value">{{ $convict->released_at?->format('F jS, Y') ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Remarks</div>
                        <div class="cell value">{{ strip_tags($convict->remark ?? 'N/A') }}</div>
                    </div>
                </div>
            </div>

            <!-- Surety Information -->
            @if ($convict->surety)
                <div class="card">
                    <h3>Surety Information</h3>
                    <div class="grid">
                        <div class="row">
                            <div class="cell label">Surety Name</div>
                            <div class="cell value">{{ $convict->surety->name ?? 'N/A' }}</div>
                        </div>
                        <div class="row">
                            <div class="cell label">Phone Number</div>
                            <div class="cell value">{{ $convict->surety->phone ?? 'N/A' }}</div>
                        </div>
                        <div class="row">
                            <div class="cell label">Address</div>
                            <div class="cell value">{{ $convict->surety->address ?? 'N/A' }}</div>
                        </div>
                        <div class="row">
                            <div class="cell label">Relationship</div>
                            <div class="cell value">{{ $convict->surety->relationship ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Offences -->
            @if ($convict->offences && $convict->offences->count() > 0)
                <div class="card">
                    <h3>Offences</h3>
                    <div class="offences-container">
                        @foreach ($convict->offences as $offence)
                            <span class="offence-badge">{{ $offence->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </body>

</html>
