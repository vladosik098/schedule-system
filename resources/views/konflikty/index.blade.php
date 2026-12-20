@extends('layouts.app')
@section('title', 'Konflikty w planie')
@section('breadcrumb', 'Konflikty')
@section('content')

<div class="page-title">Konflikty w planie zajęć</div>
<div class="page-subtitle">Automatyczne wykrywanie kolizji sal, wykładowców i grup</div>

<div class="row g-3 mt-1 mb-4">
    <div class="col-md-3">
        <div class="dark-card">
            <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;">Wszystkie konflikty</div>
            <div style="font-size:1.75rem;font-weight:700;color:{{ $statystyki['wszystkie'] > 0 ? '#f87171' : '#34d399' }};">
                {{ $statystyki['wszystkie'] }}
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dark-card">
            <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;">Kolizje sal</div>
            <div style="font-size:1.75rem;font-weight:700;color:#fbbf24;">{{ $statystyki['sala'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dark-card">
            <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;">Kolizje wykładowców</div>
            <div style="font-size:1.75rem;font-weight:700;color:#c084fc;">{{ $statystyki['wykladowca'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dark-card">
            <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;">Kolizje grup</div>
            <div style="font-size:1.75rem;font-weight:700;color:#38bdf8;">{{ $statystyki['grupa'] }}</div>
        </div>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" action="{{ route('konflikty.index') }}">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Semestr</label>
                <select name="semestr_id" class="form-control" onchange="this.form.submit()">
                    <option value="all" {{ (isset($wybranySemestrId) && $wybranySemestrId === 'all') ? 'selected' : '' }}>Wszystkie semestry</option>
                    @foreach($semestry as $sem)
                        <option value="{{ $sem->id }}" {{ (isset($wybranySemestrId) && $wybranySemestrId == $sem->id) ? 'selected' : '' }}>
                            {{ $sem->nazwa }} {{ $sem->czy_aktywny ? '★ (Aktywny)' : '' }} {{ $sem->czy_zarchiwizowany ? '(Archiwum)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Typ konfliktu</label>
                <select name="typ_konfliktu" class="form-control" onchange="this.form.submit()">
                    <option value="all" {{ $typKonfliktu === 'all' ? 'selected' : '' }}>Wszystkie typy</option>
                    <option value="sala" {{ $typKonfliktu === 'sala' ? 'selected' : '' }}>Kolizja sali</option>
                    <option value="wykladowca" {{ $typKonfliktu === 'wykladowca' ? 'selected' : '' }}>Kolizja wykładowcy</option>
                    <option value="grupa" {{ $typKonfliktu === 'grupa' ? 'selected' : '' }}>Kolizja grupy</option>
                </select>
            </div>
            <div class="col-md-auto">
                <a href="{{ route('konflikty.index') }}" class="btn btn-secondary">Resetuj</a>
            </div>
        </div>
    </form>
</div>

<div class="dark-card p-0" style="overflow:hidden;">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Typ kolizji</th>
                <th>Wspólny zasób</th>
                <th>Dzień</th>
                <th>Zajęcia 1</th>
                <th>Zajęcia 2</th>
            </tr>
        </thead>
        <tbody>
            @forelse($konflikty as $k)
            <tr>
                <td>
                    @if($k['typ'] === 'sala')
                        <span class="badge" style="background:rgba(245,158,11,.2);color:#fbbf24;">
                            <i class="bi bi-door-open"></i> {{ $k['typ_label'] }}
                        </span>
                    @elseif($k['typ'] === 'wykladowca')
                        <span class="badge" style="background:rgba(168,85,247,.2);color:#c084fc;">
                            <i class="bi bi-person-badge"></i> {{ $k['typ_label'] }}
                        </span>
                    @else
                        <span class="badge" style="background:rgba(14,165,233,.2);color:#38bdf8;">
                            <i class="bi bi-people"></i> {{ $k['typ_label'] }}
                        </span>
                    @endif
                </td>
                <td><strong style="color:#f1f5f9;">{{ $k['zasob'] }}</strong></td>
                <td>{{ $k['dzien'] }}</td>
                <td>
                    <div style="font-weight:600;color:#e2e8f0;">{{ $k['a']->nazwa }}</div>
                    <div style="font-size:.78rem;color:#94a3b8;">
                        {{ \Carbon\Carbon::parse($k['a']->od)->format('H:i') }} – {{ \Carbon\Carbon::parse($k['a']->do)->format('H:i') }}
                        • Sala: {{ $k['a']->sala ? $k['a']->sala->nazwa : '—' }}
                        • Grupa: {{ $k['a']->grupa ? $k['a']->grupa->nazwa : '—' }}
                    </div>
                    <a href="{{ route('przedmioty.edit', $k['a']->id) }}" class="btn btn-warning btn-sm mt-1">
                        <i class="bi bi-pencil"></i> Edytuj
                    </a>
                </td>
                <td>
                    <div style="font-weight:600;color:#e2e8f0;">{{ $k['b']->nazwa }}</div>
                    <div style="font-size:.78rem;color:#94a3b8;">
                        {{ \Carbon\Carbon::parse($k['b']->od)->format('H:i') }} – {{ \Carbon\Carbon::parse($k['b']->do)->format('H:i') }}
                        • Sala: {{ $k['b']->sala ? $k['b']->sala->nazwa : '—' }}
                        • Grupa: {{ $k['b']->grupa ? $k['b']->grupa->nazwa : '—' }}
                    </div>
                    <a href="{{ route('przedmioty.edit', $k['b']->id) }}" class="btn btn-warning btn-sm mt-1">
                        <i class="bi bi-pencil"></i> Edytuj
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-5" style="color:#34d399;">
                    <i class="bi bi-check-circle fs-3 d-block mb-2"></i>
                    Brak wykrytych konfliktów dla wybranych kryteriów. Plan jest spójny!
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
