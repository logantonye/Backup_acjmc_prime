<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Convict Detail</title>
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
                            <span class="pdf-header-title">Convict Information</span>
                            <span class="pdf-header-meta">{{ $convict->fullName() }}</span>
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

                    @if ($convict->charge_number)
                        <div class="row">
                            <div class="cell">
                                <h5>Charge Number</h5>
                                <p class="value">{{ $convict->charge_number }}</p>
                            </div>
                            <div class="cell"></div>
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

                    @if ($convict->sentence)
                        <div class="row">
                            <div class="cell"
                                 colspan="2">
                                <h5>Sentence Information</h5>
                                <p class="value">{{ $convict->sentence }}</p>
                            </div>
                        </div>
                    @endif
                    {{-- @endif --}}
                </div>
            </div>
        </div>
    </body>

</html>
