<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 9pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 5px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; font-weight: bold; font-size: 8pt; }
        h1 { font-size: 14pt; margin-bottom: 5px; }
        .meta { margin-bottom: 15px; font-size: 8pt; color: #555; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <div class="meta">
        <strong>Generated:</strong> {{ now()->format('d/m/Y H:i') }}
        @if(isset($filters['start_date']) && isset($filters['end_date']))
            | <strong>Period:</strong> {{ \Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                @if(isset($data[0]['application_charge_number']))
                    <th>S/N</th>
                    <th>Application/Charge No</th>
                    <th>Offence(s)</th>
                    <th>Parties</th>
                    <th>Court Name / No</th>
                    <th>Name of Magistrate</th>
                    <th>Date Forwarded</th>
                    <th>Date of Receipt</th>
                @else
                    <th>S/N</th>
                    <th>Crime Reg No</th>
                    <th>Offence(s)</th>
                    <th>Name of Suspect(s)</th>
                    <th>Division / Agency</th>
                    <th>Name of IPO</th>
                    <th>Date Received</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
                <tr>
                    @if(isset($row['application_charge_number']))
                        <td>{{ $row['serial_number'] }}</td>
                        <td>{{ $row['application_charge_number'] }}</td>
                        <td>{{ Str::limit($row['offences'], 40) }}</td>
                        <td>{{ Str::limit($row['parties'], 35) }}</td>
                        <td>{{ $row['court_name'] }}{{ $row['court_number'] !== 'N/A' ? ' / '.$row['court_number'] : '' }}</td>
                        <td>{{ $row['magistrate_name'] }}</td>
                        <td>{{ $row['forwarded_at'] }}</td>
                        <td>{{ $row['received_at'] }}</td>
                    @else
                        <td>{{ $row['serial_number'] }}</td>
                        <td>{{ $row['crime_registration_number'] }}</td>
                        <td>{{ Str::limit($row['offences'], 40) }}</td>
                        <td>{{ Str::limit($row['suspect_names'], 35) }}</td>
                        <td>{{ $row['division_name'] }}</td>
                        <td>{{ $row['ipo'] }}</td>
                        <td>{{ $row['received_at'] }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
