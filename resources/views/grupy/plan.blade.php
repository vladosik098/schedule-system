@extends('layouts.app')
@section('title', 'Plan grupy – ' . $grupa->nazwa)
@section('breadcrumb', 'Grupy / Plan')
@section('content')

<div class="page-title">Plan grupy – {{ $grupa->nazwa }}</div>
<div class="page-subtitle">Harmonogram zajęć grupy</div>

<div class="page-toolbar d-flex gap-2">
    <a href="{{ route('grupy.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
    <a href="{{ route('grupy.plan.export-pdf', array_merge(['id' => $grupa->id], request()->query())) }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Eksportuj do PDF</a>
    <a href="{{ route('grupy.plan.export-ics', array_merge(['id' => $grupa->id], request()->query())) }}" class="btn btn-info"><i class="bi bi-calendar-plus"></i> Pobierz kalendarz (.ics)</a>
</div>

<div class="filter-bar mb-3">
    <form method="GET" action="{{ route('grupy.plan', $grupa->id) }}">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Filtruj po semestrze</label>
                <select name="semestr_id" class="form-control" onchange="this.form.submit()">
                    <option value="all" {{ request('semestr_id') === 'all' ? 'selected' : '' }}>Wszystkie semestry</option>
                    @foreach($semestry as $sem)
                        <option value="{{ $sem->id }}" {{ (request('semestr_id') == $sem->id || (!request()->has('semestr_id') && $sem->czy_aktywny)) ? 'selected' : '' }}>
                            {{ $sem->nazwa }} {{ $sem->czy_aktywny ? '★ (Aktywny)' : '' }} {{ $sem->czy_zarchiwizowany ? '(Archiwum)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto">
                <a href="{{ route('grupy.plan', $grupa->id) }}" class="btn btn-secondary">Wyczyść</a>
            </div>
        </div>
    </form>
</div>

<div class="plan-table-wrap">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Przedmiot</th>
                <th>Semestr</th>
                <th>Typ</th>
                <th>Wykładowca</th>
                <th>Sala</th>
                <th>Dzień</th>
                <th>Godziny</th>
            </tr>
        </thead>
        <tbody>
            @forelse($zajecia as $zajecie)
            <tr>
                <td>
                    <span style="{{ $zajecie->status === 'Odwołane' ? 'text-decoration:line-through;color:#64748b;' : '' }}">{{ $zajecie->nazwa }}</span>
                    @if($zajecie->status === 'Odwołane')
                        <span class="badge ms-1" style="background:rgba(239,68,68,.2);color:#f87171;">Odwołane</span>
                    @elseif($zajecie->status === 'Zastępstwo')
                        <span class="badge ms-1" style="background:rgba(245,158,11,.2);color:#fbbf24;">Zastępstwo</span>
                    @endif
                    @if($zajecie->uwagi)
                        <div style="font-size:.75rem;color:#94a3b8;">{{ $zajecie->uwagi }}</div>
                    @endif
                </td>
                <td>{{ $zajecie->semestr ? $zajecie->semestr->nazwa : '—' }}</td>
                <td><span style="background:rgba(99,102,241,.2);color:#a5b4fc;padding:.2rem .55rem;border-radius:5px;font-size:.78rem;font-weight:600;">{{ $zajecie->typ }}</span></td>
                <td>
                    {{ $zajecie->wykladowca ? $zajecie->wykladowca->imie . ' ' . $zajecie->wykladowca->nazwisko : '—' }}
                    @if($zajecie->status === 'Zastępstwo' && $zajecie->zastepca)
                        <div style="font-size:.75rem;color:#fbbf24;">Zastępca: {{ $zajecie->zastepca->imie }} {{ $zajecie->zastepca->nazwisko }}</div>
                    @endif
                </td>
                <td>{{ $zajecie->sala ? $zajecie->sala->nazwa : '—' }}</td>
                <td>{{ $zajecie->dzien }}</td>
                <td style="font-variant-numeric:tabular-nums;color:#a5b4fc;">
                    {{ \Carbon\Carbon::parse($zajecie->od)->format('H:i') }} – {{ \Carbon\Carbon::parse($zajecie->do)->format('H:i') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4" style="color:#64748b;">
                    Brak zajęć dla wybranego semestru.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection