<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Penilaian</title>
    <style>
        body {
            font-family: sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1em;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: .5em;
        }

        th {
            background: #f0f0f0;
        }
    </style>
</head>

<body>
    <h1>Laporan Penilaian Kinerja</h1>
    @if (request('start_date') || request('end_date'))
        <p><strong>Periode:</strong>
            {{ request('start_date') ?? '-' }} s/d {{ request('end_date') ?? '-' }}</p>
    @endif
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Karyawan</th>
                <th>Tanggal</th>
                <th>Skor</th>
                <th>Dinilai Oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ratings as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r->employee->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->rated_at)->format('d-m-Y') }}</td>
                    <td>{{ $r->overall_score }}</td>
                    <td>{{ $r->rater->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
