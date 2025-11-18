<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <title>Case Detail</title>
        <link rel="stylesheet"
              href="{{ public_path('pdf/pdf.css') }}">
    </head>

    <body>
        <header>
            <table class="pdf-header-table">
                <tr>
                    <td class="pdf-header-cell">
                        <img src="{{ public_path('assets/logo.png') }}"
                             alt="Logo"
                             class="pdf-header-logo">
                        <div class="pdf-header-text">
                            <span class="pdf-header-app">{{ config('app.name') }}</span>
                            <span class="pdf-header-title">Case Information</span>
                            <span class="pdf-header-meta">Charge Number: {{ $case->charge_number ?? 'N/A' }}</span>
                        </div>
                    </td>
                </tr>
            </table>
        </header>

        <footer>
            Page <span class="pagenum"></span>
        </footer>

        <div class="main-content">
            <div class="card">
                <h3>General Details</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell label">Charge / Application Number</div>
                        <div class="cell value">
                            <ul class="offences-list">
                                <li>{{ $case->charge_number ?? 'N/A' }}</li>
                                @foreach ($case->chargeNumbers as $number)
                                    <li>{{ $number->name }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @if ($case->chargeNumbers->isNotEmpty())
                        <div class="row">
                            <div class="cell label">New Charge / Application Number</div>
                            <div class="cell value">
                                <ul class="offences-list">
                                    @foreach ($case->chargeNumbers as $number)
                                        <li>{{ $number->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="cell label">Court Number</div>
                        <div class="cell value">{{ $case->court_number ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Magistrate Name</div>
                        <div class="cell value">{{ $case->magistrate_name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Court Name</div>
                        <div class="cell value">{{ $case->court_name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Magisterial District</div>
                        <div class="cell value">{{ $case->magisterial_district ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Quarter Assigned</div>
                        <div class="cell value">{{ $case->quarter->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Alleged Offence(s)</div>
                        <div class="cell value">{{ $case->offences->pluck('name')->filter()->implode(', ') ?: 'N/A' }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell label">Section of the Law</div>
                        <div class="cell value">
                            @php
                                $sections = json_decode($case->sections_of_law, true);
                            @endphp
                            {{ $sections ? implode(', ', array_filter($sections)) : 'N/A' }}
                        </div>
                    </div>
                    @if ($case->caseable)
                        <div class="row">
                            <div class="cell label">Related To</div>
                            <div class="cell value">
                                {{ class_basename($case->caseable_type) }}:
                                {{ $case->caseable->name ?? ($case->caseable->fullName() ?? ($case->caseable->title ?? 'N/A')) }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <h3>Case Information</h3>
                <div class="grid">
                    <div class="row">
                        <div class="cell label">Status of Matter</div>
                        <div class="cell value">{{ $case->status?->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Bail Status</div>
                        <div class="cell value">{{ $case->bailStatus?->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Case Category</div>
                        <div class="cell value">{{ $case->category?->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Place of Detention</div>
                        <div class="cell value">{{ $case->detentionCenter?->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Date Assigned To Court</div>
                        <div class="cell value">{{ $case->assigned_at?->format('F jS, Y') ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Date of Arraignment / First Appearance</div>
                        <div class="cell value">{{ $case->arraigned_at?->format('F jS, Y') ?? 'N/A' }}</div>
                    </div>
                    @if ($case->next_adjourned_at)
                        <div class="row">
                            <div class="cell label">Next Adjourned Date</div>
                            <div class="cell value">{{ $case->next_adjourned_at?->format('F jS, Y') }}</div>
                        </div>
                    @endif
                    @if ($case->disposed_at)
                        <div class="row">
                            <div class="cell label">Date Disposed</div>
                            <div class="cell value">{{ $case->disposed_at?->format('F jS, Y') }}</div>
                        </div>
                    @endif
                    @if ($case->judgement_outcome)
                        <div class="row">
                            <div class="cell label">Judgement Outcome</div>
                            <div class="cell value">{{ $case->judgement_outcome }}</div>
                        </div>
                    @endif
                    @if ($case->evidence)
                        <div class="row">
                            <div class="cell label">Evidence</div>
                            <div class="cell value">
                                @if (is_array($case->evidence))
                                    <ul class="offences-list">
                                        @foreach ($case->evidence as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    {{ $case->evidence }}
                                @endif
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="cell label">Date Created</div>
                        <div class="cell value">{{ $case->created_at?->format('F jS, Y') ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="cell label">Last Updated</div>
                        <div class="cell value">{{ $case->updated_at?->format('F jS, Y') ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <div class="card parties-section">
                <h3>Parties Involved</h3>
                @if ($case->parties->isNotEmpty())
                    <div class="parties-grid">
                        <div class="party-row">
                            <div class="party-cell label">Name</div>
                            <div class="party-cell label">Role</div>
                            <div class="party-cell label">Contact</div>
                            <div class="party-cell label">Image</div>
                        </div>
                        @foreach ($case->parties as $party)
                            <div class="party-row">
                                <div class="party-cell party-name">{{ $party->fullName() }}</div>
                                <div class="party-cell value">{{ $party->pivot->role ?? 'N/A' }}</div>
                                <div class="party-cell value">
                                    {{ collect([$party->phone, $party->email])->filter()->implode(' / ') ?:'N/A' }}
                                </div>
                                <div class="party-cell value">
                                    @if ($party->image)
                                        <div class="party-image">
                                            <img src="{{ $party->image->file() }}"
                                                 alt="{{ $party->fullName() }}">
                                        </div>
                                    @else
                                        <div class="party-placeholder">
                                            {{ strtoupper(substr($party->fullName(), 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="no-files">No parties linked to this case.</div>
                @endif
            </div>
        </div>
    </body>

</html>
