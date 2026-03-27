<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Party Detail</title>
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
                            <span class="pdf-header-title">Party Information</span>
                            <span class="pdf-header-meta">{{ $party->fullName() }}</span>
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
