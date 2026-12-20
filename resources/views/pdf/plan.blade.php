<!DOCTYPE html>
<html lang="pl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $tytul ?? 'Plan Zajęć' }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #312e81;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #312e81;
        }
        .header .subtitle {
            margin-top: 5px;
            font-size: 12px;
            color: #64748b;
        }
        .meta-info {
            margin-bottom: 15px;
            padding: 8px 12px;
            background-color: #f8fafc;
            border-radius: 4px;
            font-size: 11px;
        }
        .meta-info table {
            width: 100%;
        }
        .meta-info td {
            padding: 2px 5px;
        }
        table.plan-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.plan-table th {
            background-color: #312e81;
            color: #ffffff;
            font-weight: bold;
            padding: 8px 6px;
            text-align: left;
            font-size: 10px;
            border: 1px solid #312e81;
        }
        table.plan-table td {
            padding: 7px 6px;
            border: 1px solid #cbd5e1;
            font-size: 10px;
        }
        table.plan-table tr:nth-child(even) {
            background-color: #f1f5f9;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            background-color: #e0e7ff;
            color: #3730a3;
        }
        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>{{ $tytul ?? 'Plan Zajęć' }}</h1>
        <div class="subtitle">{{ $podtytul ?? 'Harmonogram zajęć dydaktycznych' }}</div>
    </div>

    <div class="meta-info">
        <table>
            <tr>
                <td><strong>Semestr:</strong> {{ $semestr ? $semestr->nazwa : 'Wszystkie semestry' }}</td>
                <td style="text-align: right;"><strong>Data wygenerowania:</strong> {{ date('d.m.Y H:i') }}</td>
            </tr>
            @if(isset($dodatkoweInfo))
            <tr>
                <td colspan="2"><strong>Szczegóły:</strong> {{ $dodatkoweInfo }}</td>
            </tr>
            @endif
        </table>
    </div>

    <table class="plan-table">
        <thead>
            <tr>
                <th style="width: 25%;">Przedmiot</th>
                <th style="width: 12%;">Typ</th>
                <th style="width: 18%;">Wykładowca</th>
                <th style="width: 14%;">Grupa</th>
                <th style="width: 10%;">Sala</th>
                <th style="width: 11%;">Dzień</th>
                <th style="width: 10%;">Godziny</th>
            </tr>
        </thead>
        <tbody>
            @forelse($zajecia as $z)
            <tr>
                <td>
                    <strong style="{{ $z->status === 'Odwołane' ? 'text-decoration:line-through;color:#64748b;' : '' }}">{{ $z->nazwa }}</strong>
                    @if($z->status === 'Odwołane')
                        <div style="color:#dc2626;font-size:8px;font-weight:bold;">[ODWOŁANE]</div>
                    @elseif($z->status === 'Zastępstwo')
                        <div style="color:#d97706;font-size:8px;font-weight:bold;">[ZASTĘPSTWO]</div>
                    @endif
                </td>
                <td><span class="badge">{{ $z->typ }}</span></td>
                <td>
                    {{ $z->wykladowca ? $z->wykladowca->imie . ' ' . $z->wykladowca->nazwisko : '—' }}
                    @if($z->status === 'Zastępstwo' && $z->zastepca)
                        <div style="font-size:8px;color:#d97706;">Zastępca: {{ $z->zastepca->imie }} {{ $z->zastepca->nazwisko }}</div>
                    @endif
                </td>
                <td>{{ $z->grupa ? $z->grupa->nazwa : '—' }}</td>
                <td>{{ $z->sala ? $z->sala->nazwa : '—' }}</td>
                <td>{{ $z->dzien }}</td>
                <td>{{ \Carbon\Carbon::parse($z->od)->format('H:i') }} - {{ \Carbon\Carbon::parse($z->do)->format('H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 15px; color: #64748b;">
                    Brak zaplanowanych zajęć dla wybranych kryteriów.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        System Zarządzania Planem Zajęć • Wygenerowano automatycznie
    </div>

</body>
</html>
