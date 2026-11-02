@extends('layouts.app')
@section('title', 'Dostępność – ' . $wykladowca->imie)
@section('breadcrumb', 'Wykładowcy / Dostępność')
@section('content')

<div class="page-title">Dostępność: {{ $wykladowca->imie }} {{ $wykladowca->nazwisko }}</div>
<div class="page-subtitle">Zarządzaj dostępnością wykładowcy</div>

<div class="page-toolbar">
    <a href="{{ route('wykladowcy.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
    <a href="{{ route('dostepnosc.create', $wykladowca->id) }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Dodaj dostępność</a>
</div>

<div class="dark-card p-0" style="overflow:hidden;">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Dzień</th>
                <th>Od</th>
                <th>Do</th>
                <th style="width:160px;">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dostepnosci as $d)
            <tr>
                <td>{{ $d->dzien }}</td>
                <td>{{ $d->od }}</td>
                <td>{{ $d->do }}</td>
                <td>
                    <a href="{{ route('dostepnosc.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('dostepnosc.destroy', $d->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection