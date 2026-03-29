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
                <th>S/N</th>
                <th>Category</th>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Charge/Info No</th>
                <th>Offence(s)</th>
                <th>Section of Law</th>
                <th>Date of Arraignment</th>
                <th>Judge / Magistrate</th>
                <th>Sentence</th>
                <th>Date of Sentence</th>
                <th>Date of Completion</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
                <tr>
                    <td>{{ $row['serial_number'] }}</td>
                    <td>{{ $row['category'] }}</td>
                    <td>{{ $row['convict_name'] }}</td>
                    <td>{{ $row['gender'] }}</td>
                    <td>{{ $row['charge_number'] ?? 'N/A' }}</td>
                    <td>{{ Str::limit($row['offence'], 40) }}</td>
                    <td>{{ $row['section_of_law'] ?? 'N/A' }}</td>
                    <td>{{ $row['arraigned_at'] ?? 'N/A' }}</td>
                    <td>{{ $row['judge_magistrate'] ?? 'N/A' }}</td>
                    <td>{{ $row['sentence'] }}</td>
                    <td>{{ $row['sentenced_at'] ?? 'N/A' }}</td>
                    <td>{{ $row['released_at'] ?? 'N/A' }}</td>
                    <td>{{ $row['status'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
