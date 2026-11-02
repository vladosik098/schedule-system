@extends('layouts.app')
@section('title', 'Plan zajęć – ' . $wykladowca->imie)
@section('breadcrumb', 'Wykładowcy / Plan zajęć')
@section('content')

<div class="page-title">Plan zajęć – {{ $wykladowca->imie }} {{ $wykladowca->nazwisko }}</div>
<div class="page-subtitle">Harmonogram zajęć wykładowcy</div>

<div class="page-toolbar">
    <a href="{{ route('wykladowcy.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
</div>

<div class="plan-table-wrap">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Przedmiot</th>
                <th>Grupa</th>
                <th>Sala</th>
                <th>Dzień</th>
                <th>Godziny</th>
            </tr>
        </thead>
        <tbody>
            @foreach($zajecia as $zajecie)
            <tr>
                <td>{{ $zajecie->nazwa }}</td>
                <td>{{ $zajecie->grupa->nazwa }}</td>
                <td>{{ $zajecie->sala->nazwa }}</td>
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