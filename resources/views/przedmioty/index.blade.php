@extends('layouts.app')
@section('title', 'Przedmioty')
@section('breadcrumb', 'Przedmioty')
@section('content')

<div class="page-title">Lista przedmiotów</div>
<div class="page-subtitle">Zarządzaj planem zajęć</div>

@if(session('warning'))
<div class="alert alert-warning mt-3 mb-3" style="background:rgba(245,158,11,.15);border:1px solid #f59e0b;color:#fcd34d;border-radius:8px;">
    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('warning') }}
</div>
@endif

<div class="page-toolbar d-flex gap-2">
    <a href="{{ route('przedmioty.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Dodaj przedmiot</a>
    <a href="{{ route('przedmioty.export-pdf', request()->query()) }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Eksportuj do PDF</a>
</div>

<div class="filter-bar">
    <form method="GET" action="{{ route('przedmioty.index') }}">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Szukaj po nazwie</label>
                <input type="text" name="szukaj" class="form-control" placeholder="np. PZS, ENG..." value="{{ request('szukaj') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Filtruj po dniu</label>
                <select name="dzien" class="form-control">
                    <option value="">Wszystkie dni</option>
                    <option value="Poniedziałek" {{ request('dzien') == 'Poniedziałek' ? 'selected' : '' }}>Poniedziałek</option>
                    <option value="Wtorek" {{ request('dzien') == 'Wtorek' ? 'selected' : '' }}>Wtorek</option>
                    <option value="Środa" {{ request('dzien') == 'Środa' ? 'selected' : '' }}>Środa</option>
                    <option value="Czwartek" {{ request('dzien') == 'Czwartek' ? 'selected' : '' }}>Czwartek</option>
                    <option value="Piątek" {{ request('dzien') == 'Piątek' ? 'selected' : '' }}>Piątek</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Filtruj po semestrze</label>
                <select name="semestr_id" class="form-control">
                    <option value="all" {{ (isset($wybranySemestrId) && $wybranySemestrId === 'all') ? 'selected' : '' }}>Wszystkie semestry</option>
                    @foreach($semestry as $sem)
                        <option value="{{ $sem->id }}" {{ (isset($wybranySemestrId) && $wybranySemestrId == $sem->id) ? 'selected' : '' }}>
                            {{ $sem->nazwa }} {{ $sem->czy_aktywny ? '★ (Aktywny)' : '' }} {{ $sem->czy_zarchiwizowany ? '(Archiwum)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Szukaj</button>
                <a href="{{ route('przedmioty.index') }}" class="btn btn-secondary">Wyczyść</a>
            </div>
        </div>
    </form>
</div>

<div class="dark-card p-0" style="overflow:hidden;">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Nazwa</th>
                <th>Typ</th>
                <th>Wykładowca</th>
                <th>Sala</th>
                <th>Kierunek</th>
                <th>Semestr</th>
                <th>Dzień</th>
                <th>Czas</th>
                <th style="width:180px;">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @foreach($przedmioty as $p)
            <tr>
                <td style="font-weight:500;">
                    <span style="{{ $p->status === 'Odwołane' ? 'text-decoration:line-through;color:#64748b;' : '' }}">{{ $p->nazwa }}</span>
                    @if($p->status === 'Odwołane')
                        <span class="badge ms-1" style="background:rgba(239,68,68,.2);color:#f87171;">Odwołane</span>
                    @elseif($p->status === 'Zastępstwo')
                        <span class="badge ms-1" style="background:rgba(245,158,11,.2);color:#fbbf24;">Zastępstwo</span>
                    @endif
                    @if($p->uwagi)
                        <div style="font-size:.75rem;color:#94a3b8;">{{ $p->uwagi }}</div>
                    @endif
                </td>
                <td><span style="background:rgba(99,102,241,.2);color:#a5b4fc;padding:.2rem .55rem;border-radius:5px;font-size:.75rem;font-weight:600;">{{ $p->typ }}</span></td>
                <td>
                    {{ $p->wykladowca->imie }} {{ $p->wykladowca->nazwisko }}
                    @if($p->status === 'Zastępstwo' && $p->zastepca)
                        <div style="font-size:.75rem;color:#fbbf24;">
                            <i class="bi bi-arrow-right-short"></i> Zastępca: {{ $p->zastepca->imie }} {{ $p->zastepca->nazwisko }}
                        </div>
                    @endif
                </td>
                <td>
                    {{ $p->sala->nazwa }}
                    @if($p->grupa && $p->sala && $p->grupa->liczba_studentow && $p->sala->pojemnosc && $p->grupa->liczba_studentow > $p->sala->pojemnosc)
                        <div style="font-size:.74rem;color:#fbbf24;">
                            <i class="bi bi-exclamation-triangle"></i> Za mała sala ({{ $p->grupa->liczba_studentow }}/{{ $p->sala->pojemnosc }})
                        </div>
                    @endif
                </td>
                <td>{{ $p->kierunek->nazwa }}</td>
                <td>
                    @if($p->semestr)
                        <span style="color:#e2e8f0;">{{ $p->semestr->nazwa }}</span>
                    @else
                        <span style="color:#64748b;">—</span>
                    @endif
                </td>
                <td>{{ $p->dzien }}</td>
                <td style="font-variant-numeric:tabular-nums;color:#a5b4fc;">
                    {{ \Carbon\Carbon::parse($p->od)->format('H:i') }} – {{ \Carbon\Carbon::parse($p->do)->format('H:i') }}
                </td>
                <td>
                    <a href="{{ route('przedmioty.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('przedmioty.destroy', $p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Del</button>
                    </form>
                    <form action="{{ route('przedmioty.copy', $p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button class="btn btn-secondary btn-sm">Kopiuj</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection