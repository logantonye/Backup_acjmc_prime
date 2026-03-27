<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Suspect Detail</title>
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
                            <span class="pdf-header-title">Suspect Information</span>
                            <span class="pdf-header-meta">{{ $suspect->fullname() }}</span>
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
