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
            font-weight: bold;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
        }
        
        .info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .info p {
            margin: 5px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th {
            background-color: #007bff;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #0056b3;
        }
        
        td {
            padding: 8px;
            border: 1px solid #ddd;
            vertical-align: top;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-draft {
            background-color: #6c757d;
            color: white;
        }
        
        .status-issued {
            background-color: #28a745;
            color: white;
        }
        
        .status-expired {
            background-color: #ffc107;
            color: black;
        }
        
        .status-cancelled {
            background-color: #dc3545;
            color: white;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-muted {
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Platforma Pro-Manager - Raport Avize PMO/SN</p>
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
                    <th>Serie/Nr.</th>
                    <th>Angajat</th>
                    <th>Funcția</th>
                    <th>Companie</th>
                    <th>CUI</th>
                    <th>Data Emiterii</th>
                    <th>Valabil Până</th>
                    <th>Status</th>
                    <th>Psiholog</th>
                    <th>Creat de</th>
                    <th>Cabinet</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $aviz)
                <tr>
                    <td>{{ $aviz->id }}</td>
                    <td><strong>{{ $aviz->series }}/{{ $aviz->number }}</strong></td>
                    <td>{{ $aviz->employee_name }}</td>
                    <td>{{ $aviz->employee_position }}</td>
                    <td>{{ $aviz->company_name }}</td>
                    <td>{{ $aviz->company_cui }}</td>
                    <td>{{ $aviz->issue_date->format('d.m.Y') }}</td>
                    <td>
                        @if($aviz->valid_until)
                            {{ $aviz->valid_until->format('d.m.Y') }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="status-badge status-{{ $aviz->status }}">
                            {{ $aviz->status_label }}
                        </span>
                    </td>
                    <td>{{ $aviz->psychologist_name }}</td>
                    <td>{{ $aviz->creator->name ?? '' }}</td>
                    <td>{{ $aviz->cabinet->name ?? '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="text-center">
            <p><strong>Nu există avize PMO/SN.</strong></p>
        </div>
    @endif

    <div class="footer">
        <p>Raport generat automat de sistemul Pro-Manager</p>
        <p>© {{ date('Y') }} Pro-Manager - Platformă SaaS pentru Cabinete de Psihologie</p>
    </div>
</body>
</html>
