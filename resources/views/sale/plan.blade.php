@extends('layouts.app')
@section('title', 'Plan sali – ' . $sala->nazwa)
@section('breadcrumb', 'Sale / Plan')
@section('content')

<div class="page-title">Plan sali – {{ $sala->nazwa }}</div>
<div class="page-subtitle">Harmonogram zajęć w sali</div>

<div class="page-toolbar d-flex gap-2">
    <a href="{{ route('sale.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
    <a href="{{ route('sale.plan.export-pdf', array_merge(['id' => $sala->id], request()->query())) }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Eksportuj do PDF</a>
</div>

<div class="filter-bar mb-3">
    <form method="GET" action="{{ route('sale.plan', $sala->id) }}">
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
                <a href="{{ route('sale.plan', $sala->id) }}" class="btn btn-secondary">Wyczyść</a>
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
                <th>Grupa</th>
                <th>Dzień</th>
                <th>Godziny</th>
            </tr>
        </thead>
        <tbody>
            @forelse($zajecia as $zajecie)
            <tr>
                <td>{{ $zajecie->nazwa }}</td>
                <td>{{ $zajecie->semestr ? $zajecie->semestr->nazwa : '—' }}</td>
                <td><span style="background:rgba(99,102,241,.2);color:#a5b4fc;padding:.2rem .55rem;border-radius:5px;font-size:.78rem;font-weight:600;">{{ $zajecie->typ }}</span></td>
                <td>{{ $zajecie->wykladowca ? $zajecie->wykladowca->imie . ' ' . $zajecie->wykladowca->nazwisko : '—' }}</td>
                <td>{{ $zajecie->grupa ? $zajecie->grupa->nazwa : '—' }}</td>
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
