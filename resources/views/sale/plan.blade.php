@extends('layouts.app')
@section('title', 'Plan sali – ' . $sala->nazwa)
@section('breadcrumb', 'Sale / Plan')
@section('content')

<div class="page-title">Plan sali – {{ $sala->nazwa }}</div>
<div class="page-subtitle">Harmonogram zajęć w sali</div>

<div class="page-toolbar">
    <a href="{{ route('sale.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
</div>

<div class="plan-table-wrap">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Przedmiot</th>
                <th>Typ</th>
                <th>Wykładowca</th>
                <th>Grupa</th>
                <th>Dzień</th>
                <th>Godziny</th>
            </tr>
        </thead>
        <tbody>
            @foreach($zajecia as $zajecie)
            <tr>
                <td>{{ $zajecie->nazwa }}</td>
                <td><span style="background:rgba(99,102,241,.2);color:#a5b4fc;padding:.2rem .55rem;border-radius:5px;font-size:.78rem;font-weight:600;">{{ $zajecie->typ }}</span></td>
                <td>{{ $zajecie->wykladowca->imie }} {{ $zajecie->wykladowca->nazwisko }}</td>
                <td>{{ $zajecie->grupa->nazwa }}</td>
                <td>{{ $zajecie->dzien }}</td>
                <td style="font-variant-numeric:tabular-nums;color:#a5b4fc;">
                    {{ \Carbon\Carbon::parse($zajecie->od)->format('H:i') }} – {{ \Carbon\Carbon::parse($zajecie->do)->format('H:i') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
