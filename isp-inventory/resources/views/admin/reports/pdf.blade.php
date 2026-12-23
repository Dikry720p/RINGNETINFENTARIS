<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>{{ $report['title'] }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }

        h1 {
            font-size: 15px;
            margin: 0 0 4px 0;
        }

        .meta {
            font-size: 9px;
            color: #475569;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            text-align: left;
        }

        th {
            background-color: #f1f5f9;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>{{ $report['title'] }}</h1>
    <div class="meta">
        {{ config('app.name', 'Inventaris ISP') }} | Dicetak: {{ now()->format('d/m/Y H:i') }}
        @if (!empty($filters['date_from']) || !empty($filters['date_to']))
            | Periode: {{ $filters['date_from'] ?: 'awal' }} s/d {{ $filters['date_to'] ?: 'sekarang' }}
        @endif
    </div>
    <table>
        <thead>
            <tr>
                @foreach ($report['columns'] as $col)
                    <th>{{ $col }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($report['rows'] as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($report['columns']) }}" style="text-align: center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
