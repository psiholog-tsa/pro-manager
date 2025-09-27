<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .info p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            font-size: 10px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Platforma Pro-Manager - Raport Clienți</p>
    </div>

    <div class="info">
        <p><strong>Generat la:</strong> {{ $generated_at }}</p>
        <p><strong>Generat de:</strong> {{ $generated_by }}</p>
        <p><strong>Total înregistrări:</strong> {{ $data->count() }}</p>
    </div>

    @if($data->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nume</th>
                    <th>Prenume</th>
                    <th>CNP</th>
                    <th>Data Nașterii</th>
                    <th>Telefon</th>
                    <th>Email</th>
                    <th>Localitatea</th>
                    <th>Creat de</th>
                    <th>Cabinet</th>
                    <th>Data Creării</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $client)
                <tr>
                    <td>{{ $client->id }}</td>
                    <td>{{ $client->last_name }}</td>
                    <td>{{ $client->first_name }}</td>
                    <td>{{ $client->masked_cnp ?? '' }}</td>
                    <td>{{ $client->birth_date ? \Carbon\Carbon::parse($client->birth_date)->format('d.m.Y') : '' }}</td>
                    <td>{{ $client->phone }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->locality }}</td>
                    <td>{{ $client->creator->name ?? '' }}</td>
                    <td>{{ $client->cabinet->name ?? '' }}</td>
                    <td>{{ $client->created_at ? $client->created_at->format('d.m.Y H:i') : '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            Nu există date de afișat.
        </div>
    @endif

    <div class="footer">
        <p>Acest raport a fost generat automat de sistemul Pro-Manager.</p>
        <p>© {{ date('Y') }} Pro-Manager - Platformă SaaS pentru Cabinete de Psihologie</p>
    </div>
</body>
</html>
