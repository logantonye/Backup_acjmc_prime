<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Convict Detail</title>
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

            .offences-list {
                margin: 0;
                padding: 0 0 0 20px;
            }

            .offences-list li {
                margin-bottom: 5px;
                color: #4b5563;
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
                            {{ config('app.name') }} | Convict Information: {{ $convict->fullName() }}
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
                <div class="grid">
                    <div class="row">
                        <div class="cell"
                             style="width: 30%;">
                            @if ($convict->image)
                                <div class="image-main">
                                    <img src="{{ public_path('storage/' . $convict->image->path) }}"
                                         alt="{{ $convict->fullName() }}">
                                </div>
                            @else
                                <div class="image-main">
                                    <div class="initials-placeholder">
                                        {{ substr($convict->fname, 0, 1) }}{{ substr($convict->lname, 0, 1) }}
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="cell"
                             style="width: 70%;">
                            <div class="grid">
                                <div class="row">
                                    <div class="cell">
                                        <h5>Full Name</h5>
                                        <p class="value">{{ $convict->fullName() }}</p>
                                    </div>
                                    <div class="cell">
                                        <h5>Phone Number</h5>
                                        <p class="value">{{ $convict->phone_number }}</p>
                                    </div>
                                </div>
                                @if ($convict->mname)
                                    <div class="row">
                                        <div class="cell">
                                            <h5>Other Names</h5>
                                            <p class="value">{{ $convict->mname }}</p>
                                        </div>
                                        @if ($convict->occupation)
                                            <div class="cell">
                                                <h5>Occupation</h5>
                                                <p class="value">{{ $convict->occupation }}</p>
                                            </div>
                                        @else
                                            <div class="cell"></div>
                                        @endif
                                    </div>
                                @elseif($convict->occupation)
                                    <div class="row">
                                        <div class="cell">
                                            <h5>Occupation</h5>
                                            <p class="value">{{ $convict->occupation }}</p>
                                        </div>
                                        <div class="cell"></div>
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="cell">
                                        <h5>State</h5>
                                        <p class="value">{{ $convict->state }}</p>
                                    </div>
                                    <div class="cell">
                                        <h5>LGA</h5>
                                        <p class="value">{{ $convict->lga }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="cell">
                                        <h5>Nationality</h5>
                                        <p class="value">{{ $convict->nationality }}</p>
                                    </div>
                                    <div class="cell">
                                        <h5>Date of Birth</h5>
                                        <p class="value">{{ $convict->dob?->format('F jS, Y') }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="cell">
                                        <h5>Religion</h5>
                                        <p class="value">{{ $convict->religion }}</p>
                                    </div>
                                    <div class="cell">
                                        <h5>Tribe</h5>
                                        <p class="value">{{ $convict->tribe }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="cell">
                                        <h5>Gender</h5>
                                        <p class="value">{{ $convict->gender }}</p>
                                    </div>
                                    <div class="cell"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Convict Information -->
            <div class="card">
                <h3>Convict Information</h3>
                <div class="grid">
                    <div class="row">
                        {{-- <div class="cell">
                            <h5>Status</h5>
                            <p class="value">{{ $convict->status?->name }}</p>
                        </div> --}}
                        <div class="cell">
                            <h5>Category</h5>
                            <p class="value">{{ $convict->category?->name }}</p>
                        </div>
                    </div>

                    @if ($convict->offences->isNotEmpty())
                        <div class="row">
                            <div class="cell"
                                 colspan="2">
                                <h5>Offences</h5>
                                <ul class="offences-list">
                                    @foreach ($convict->offences as $offence)
                                        <li>{{ $offence->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="cell">
                            <h5>Convicted Court</h5>
                            <p class="value">{{ $convict->convictable?->name ?? $convict->convictable?->fullName() }}
                            </p>
                        </div>
                        <div class="cell">
                            <h5>Date Added</h5>
                            <p class="value">{{ $convict->created_at->format('F jS, Y') }}</p>
                        </div>
                    </div>

                    {{-- @if ($convict->category_id == 2) --}}
                    @if ($convict->court_number || $convict->court_name)
                        <div class="row">
                            @if ($convict->court_number)
                                <div class="cell">
                                    <h5>Court Number</h5>
                                    <p class="value">{{ $convict->court_number }}</p>
                                </div>
                            @else
                                <div class="cell"></div>
                            @endif
                            @if ($convict->court_name)
                                <div class="cell">
                                    <h5>Court Name</h5>
                                    <p class="value">{{ $convict->court_name }}</p>
                                </div>
                            @else
                                <div class="cell"></div>
                            @endif
                        </div>
                    @endif

                    @if ($convict->magistrate_judge || $convict->convicted_at)
                        <div class="row">
                            @if ($convict->magistrate_judge)
                                <div class="cell">
                                    <h5>Magistrate/Judge</h5>
                                    <p class="value">{{ $convict->magistrate_judge }}</p>
                                </div>
                            @else
                                <div class="cell"></div>
                            @endif
                            @if ($convict->convicted_at)
                                <div class="cell">
                                    <h5>Date of Conviction</h5>
                                    <p class="value">{{ $convict->convicted_at->format('F jS, Y') }}</p>
                                </div>
                            @else
                                <div class="cell"></div>
                            @endif
                        </div>
                    @endif
                    {{-- @endif --}}
                </div>
            </div>
        </div>
    </body>

</html>
