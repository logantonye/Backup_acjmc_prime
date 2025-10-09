<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Suspect Detail</title>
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

            /* More images grid */
            .images-grid {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 10px;
            }

            .image-item {
                width: 150px;
                height: 150px;
                border: 1px solid #ccc;
                overflow: hidden;
            }

            .image-item img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            /* Page break helper */
            .page-break {
                page-break-before: auto;
            }

            /* Better page break control for images */
            .images-container {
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

            /* File placeholder for non-image files */
            .file-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 100%;
                background-color: #f3f4f6;
                font-size: 12px;
                color: #9ca3af;
                text-align: center;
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
                            {{ config('app.name') }} | Suspect Information: {{ $suspect->fullname() }}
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
                    <!-- Image of Suspect -->
                    <div style="display: table-cell; width: 35%; vertical-align: top;">
                        <h5>Image of Suspect</h5>
                        @if ($suspect->images->isNotEmpty())
                            <div class="image-main">
                                <!-- Added explicit dimensions for better PDF rendering -->
                                <img src="{{ public_path('storage/' . $suspect->images->first()->path) }}"
                                     alt="Suspect Image"
                                     width="200"
                                     height="250">
                            </div>
                        @else
                            <div class="image-main">
                                <div class="initials-placeholder">
                                    <span>{{ $suspect->initials() }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div style="display: table-cell; width: 65%; vertical-align: top;">
                        <div class="grid">
                            <div class="row">
                                <div class="cell label">Full Name</div>
                                <div class="cell value">{{ $suspect->fullname() }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">State of Origin</div>
                                <div class="cell value">{{ $suspect->state }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Local Government Area</div>
                                <div class="cell value">{{ $suspect->lga }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Nationality</div>
                                <div class="cell value">{{ $suspect->nationality }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Gender</div>
                                <div class="cell value">{{ $suspect->gender }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Date of Birth</div>
                                <div class="cell value">{{ $suspect->dob?->format('F jS, Y') }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Phone Number</div>
                                <div class="cell value">{{ $suspect->phone }}</div>
                            </div>
                            {{-- <div class="row">
                            <div class="cell label">Email</div>
                            <div class="cell value">{{ $suspect->email }}</div>
                        </div> --}}
                            <div class="row">
                                <div class="cell label">Occupation</div>
                                <div class="cell value">{{ $suspect->occupation }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>Suspect Info</h3>
                <div style="display: table; width: 100%;">

                    <div style="display: table-cell; width: 65%; vertical-align: top;">
                        <div class="grid">
                            <div class="row">
                                <div class="cell label">Suspect Id</div>
                                <div class="cell value">{{ $suspect->id }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Status Of Suspect</div>
                                <div class="cell value">{{ $suspect->status->name }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Arrested with Warrant</div>
                                @if ($suspect->arrest_warrant)
                                    <div class="cell value">Yes</div>
                                @else
                                    <div class="cell value">No</div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="cell label">Arrested with Search Warrant</div>
                                @if ($suspect->search_warrant)
                                    <div class="cell value">Yes</div>
                                @else
                                    <div class="cell value">No</div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="cell label">Offence Category</div>
                                <div class="cell value">
                                    {{ collect($suspect->offenceCategory)->pluck('name')->implode(', ') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="cell label">Date Of Arrest</div>
                                <div class="cell value">{{ $suspect->arrested_at?->format('F jS, Y') }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Date Of Release</div>
                                <div class="cell value">
                                    @if ($suspect->released_at)
                                        {{ $suspect->released_at->format('F jS, Y') }}
                                    @elseif ($suspect->arrested_at)
                                        Still in detention
                                    @else
                                        N/A
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="cell label">Duration of Detention</div>
                                <div class="cell value">
                                    @if ($suspect->detention_duration)
                                        {{ $suspect->detention_duration }}
                                    @elseif ($suspect->arrested_at && !$suspect->released_at)
                                        {{ $suspect->arrested_at->diffForHumans(null, true) }}
                                    @elseif ($suspect->arrested_at && $suspect->released_at)
                                        {{ $suspect->arrested_at->diffForHumans($suspect->released_at, true) }}
                                    @else
                                        N/A
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="cell label">Religion</div>
                                <div class="cell value">{{ $suspect->religion }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Tribe</div>
                                <div class="cell value">{{ $suspect->tribe }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Officer Arresting Suspect</div>
                                <div class="cell value">{{ $suspect->arrest_officer }}</div>
                            </div>
                            <div class="row">
                                <div class="cell label">Items Recovered From Suspect</div>
                                <div class="cell value">{{ implode(', ', json_decode($suspect->items, true) ?? []) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="cell label">Exhibits Recovered</div>
                                <div class="cell value">
                                    {{ implode(', ', json_decode($suspect->exhibits, true) ?? []) }}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- More Images -->
            @if ($suspect->images->count() > 1)
                <div class="card images-container">
                    <h3>Additional Images of Suspect</h3>
                    <div class="images-grid">
                        @foreach ($suspect->images->skip(1) as $image)
                            <div class="image-item">
                                @if (Str::contains($image->mime_type ?? 'image', 'image'))
                                    <img src="{{ public_path('storage/' . $image->path) }}"
                                         alt="Suspect Image"
                                         width="150"
                                         height="150">
                                @else
                                    <div class="file-placeholder">
                                        <span>{{ strtoupper(pathinfo($image->path, PATHINFO_EXTENSION)) }} File</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </body>

</html>
