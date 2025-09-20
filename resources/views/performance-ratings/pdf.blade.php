<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Penilaian {{ $r->employee->name }}</title>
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
    <h1>Penilaian Kinerja</h1>
    <p><strong>Karyawan:</strong> {{ $r->employee->name }}</p>
    <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($r->rated_at)->format('d-m-Y') }}</p>
    <p><strong>Dinilai Oleh:</strong> {{ $r->rater->name }}</p>
    <p><strong>Overall Score:</strong> {{ $r->overall_score }}</p>
    <hr>
    <h2>Detail Kompetensi</h2>
    <table>
        <thead>
            <tr>
                <th>Kompetensi</th>
                <th>Bobot</th>
                <th>Skor</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($r->competencies as $comp)
                <tr>
                    <td>{{ $comp->name }}</td>
                    <td>{{ $comp->weight }}</td>
                    <td>{{ $comp->pivot->score }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @if ($r->notes)
        <h2>Catatan</h2>
        <p>{{ $r->notes }}</p>
    @endif
</body>

</html>
