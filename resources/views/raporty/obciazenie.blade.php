@extends('layouts.app')
@section('title', 'Raport obciążenia wykładowców')
@section('breadcrumb', 'Raporty / Obciążenie')
@section('content')

<div class="page-title">Raport obciążenia dydaktycznego</div>
<div class="page-subtitle">Zestawienie tygodniowej liczby godzin wykładów i laboratoriów (z wyłączeniem zajęć odwołanych)</div>

<div class="row g-3 mt-1 mb-4">
    <div class="col-md-4">
        <div class="dark-card">
            <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;">Suma godzin / tydzień</div>
            <div style="font-size:1.75rem;font-weight:700;color:#818cf8;">{{ number_format($podsumowanie['suma'], 2) }} h</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dark-card">
            <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;">Wykłady / tydzień</div>
            <div style="font-size:1.75rem;font-weight:700;color:#38bdf8;">{{ number_format($podsumowanie['wyklady'], 2) }} h</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dark-card">
            <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;">Laboratoria / tydzień</div>
            <div style="font-size:1.75rem;font-weight:700;color:#34d399;">{{ number_format($podsumowanie['laboratoria'], 2) }} h</div>
        </div>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" action="{{ route('raporty.obciazenie') }}">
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
            <div class="col-md-auto">
                <a href="{{ route('raporty.obciazenie') }}" class="btn btn-secondary">Resetuj</a>
            </div>
        </div>
    </form>
</div>

<div class="dark-card p-0" style="overflow:hidden;">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Wykładowca</th>
                <th>Liczba zajęć</th>
                <th>Wykłady (h/tyg.)</th>
                <th>Laboratoria (h/tyg.)</th>
                <th>Suma (h/tyg.)</th>
                <th style="width:180px;">Udział</th>
                <th style="width:120px;">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($raport as $r)
            <tr>
                <td>
                    <strong style="color:#f1f5f9;">{{ $r['wykladowca']->imie }} {{ $r['wykladowca']->nazwisko }}</strong>
                    @if($r['wykladowca']->email)
                        <div style="font-size:.75rem;color:#64748b;">{{ $r['wykladowca']->email }}</div>
                    @endif
                </td>
                <td>{{ $r['liczba_zajec'] }}</td>
                <td style="color:#38bdf8;font-variant-numeric:tabular-nums;">{{ number_format($r['godz_wyklad'], 2) }} h</td>
                <td style="color:#34d399;font-variant-numeric:tabular-nums;">{{ number_format($r['godz_lab'], 2) }} h</td>
                <td style="color:#a5b4fc;font-weight:700;font-variant-numeric:tabular-nums;">{{ number_format($r['suma_godzin'], 2) }} h</td>
                <td>
                    @php
                        $pct = round(($r['suma_godzin'] / $maxGodzin) * 100);
                    @endphp
                    <div style="background:#0f172a;border-radius:6px;height:8px;overflow:hidden;">
                        <div style="width:{{ $pct }}%;background:linear-gradient(90deg,#6366f1,#38bdf8);height:100%;"></div>
                    </div>
                </td>
                <td>
                    <a href="{{ route('wykladowcy.plan', ['id' => $r['wykladowca']->id, 'semestr_id' => $wybranySemestrId]) }}" class="btn btn-info btn-sm">
                        <i class="bi bi-calendar3"></i> Plan
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4" style="color:#64748b;">
                    Brak wykładowców w systemie.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
