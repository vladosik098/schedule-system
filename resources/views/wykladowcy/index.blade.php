@extends('layouts.app')
@section('title', 'Wykładowcy')
@section('breadcrumb', 'Wykładowcy')
@section('content')

<div class="page-title">Lista wykładowców</div>
<div class="page-subtitle">Zarządzaj wykładowcami i ich dostępnością</div>

<div class="page-toolbar">
    <a href="{{ route('wykladowcy.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Dodaj nowego</a>
</div>

<div class="dark-card p-0" style="overflow:hidden;">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Imię</th>
                <th>Nazwisko</th>
                <th>Email</th>
                <th>Dostępność</th>
                <th style="width:260px;">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @foreach($wykladowcy as $w)
            <tr>
                <td>{{ $w->imie }}</td>
                <td>{{ $w->nazwisko }}</td>
                <td style="color:#64748b;">{{ $w->email }}</td>
                <td>
                    @foreach($w->dostepnosci as $d)
                    <div style="font-size:.78rem;color:#94a3b8;">
                        {{ $d->dzien }}
                        {{ \Carbon\Carbon::parse($d->od)->format('H:i') }} –
                        {{ \Carbon\Carbon::parse($d->do)->format('H:i') }}
                    </div>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('dostepnosc.index', $w->id) }}" class="btn btn-secondary btn-sm">Dostępność</a>
                    <a href="{{ route('wykladowcy.plan', $w->id) }}" class="btn btn-info btn-sm">Plan zajęć</a>
                    <a href="{{ route('wykladowcy.edit', $w->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('wykladowcy.destroy', $w->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Del</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection