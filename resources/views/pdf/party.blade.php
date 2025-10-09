<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Party Detail</title>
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
                            {{ config('app.name') }} | Party Information: {{ $party->fullName() }}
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
                        <div class="cell">
                            <div class="image-main">
                                @if ($party->image)
                                    <img src="{{ public_path('storage/' . $party->image->path) }}"
                                         alt="{{ $party->fullName() }}'s photo">
                                @else
                                    <div class="initials-placeholder">
                                        {{ substr($party->fname, 0, 1) }}{{ substr($party->lname, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="cell">
                            <div class="grid">
                                <div class="row">
                                    <div class="cell label">Full Name</div>
                                    <div class="cell value">{{ $party->fullName() }}</div>
                                </div>
                                <div class="row">
                                    <div class="cell label">Phone Number</div>
                                    <div class="cell value">{{ $party->phone }}</div>
                                </div>
                                {{-- <div class="row">
                                    <div class="cell label">Email</div>
                                    <div class="cell value">{{ $party->email }}</div>
                                </div> --}}
                                <div class="row">
                                    <div class="cell label">Nationality</div>
                                    <div class="cell value">{{ $party->nationality }}</div>
                                </div>
                                <div class="row">
                                    <div class="cell label">State</div>
                                    <div class="cell value">{{ $party->state }}</div>
                                </div>
                                <div class="row">
                                    <div class="cell label">LGA</div>
                                    <div class="cell value">{{ $party->lga }}</div>
                                </div>
                                <div class="row">
                                    <div class="cell label">Date of Birth</div>
                                    <div class="cell value">{{ $party->dob?->format('F jS, Y') }}</div>
                                </div>
                                <div class="row">
                                    <div class="cell label">Occupation</div>
                                    <div class="cell value">{{ $party->occupation }}</div>
                                </div>
                                <div class="row">
                                    <div class="cell label">Gender</div>
                                    <div class="cell value">{{ $party->gender }}</div>
                                </div>
                                <div class="row">
                                    <div class="cell label">Religion</div>
                                    <div class="cell value">{{ $party->religion }}</div>
                                </div>
                                <div class="row">
                                    <div class="cell label">Tribe</div>
                                    <div class="cell value">{{ $party->tribe }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Party Information -->
            <div class="card">
                <h3>Party Information</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell">
                            <div class="label">Status</div>
                            <div class="value">{{ $party->status?->name }}</div>
                        </div>
                    </div>

                    @if ($party->offences->isNotEmpty())
                        <div class="row">
                            <div class="cell">
                                <div class="label">Offences</div>
                                <ul class="offences-list">
                                    @foreach ($party->offences as $offence)
                                        <li>{{ $offence->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="cell">
                            <div class="label">Date Added</div>
                            <div class="value">{{ $party->created_at->format('F jS, Y') }}</div>
                        </div>
                        <div class="cell">
                            <div class="label">Last Updated</div>
                            <div class="value">{{ $party->updated_at->format('F jS, Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>

</html>
