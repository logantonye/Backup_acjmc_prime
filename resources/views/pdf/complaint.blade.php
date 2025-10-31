<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Complaint Detail</title>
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
                            <span class="pdf-header-title">Complaint Information</span>
                            <span class="pdf-header-meta">{{ $complaint->title }}</span>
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
