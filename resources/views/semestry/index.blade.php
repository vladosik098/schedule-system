@extends('layouts.app')
@section('title', 'Semestry')
@section('breadcrumb', 'Semestry')
@section('content')

<div class="page-title">Lista semestrów</div>
<div class="page-subtitle">Zarządzaj semestrami i okresami akademickimi</div>

@if(session('success'))
<div class="alert alert-success mt-3 mb-3" style="background:rgba(16,185,129,.15);border:1px solid #10b981;color:#6ee7b7;border-radius:8px;">
    {{ session('success') }}
</div>
@endif

<div class="page-toolbar">
    <a href="{{ route('semestry.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Dodaj semestr
    </a>
</div>

<div class="dark-card p-0" style="overflow:hidden;">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Nazwa</th>
                <th>Rok akademicki</th>
                <th>Data rozpoczęcia</th>
                <th>Data zakończenia</th>
                <th>Status</th>
                <th style="width:260px;">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($semestry as $s)
            <tr>
                <td>
                    <strong style="color:#f1f5f9;">{{ $s->nazwa }}</strong>
                    @if($s->czy_aktywny)
                        <span class="ms-1" title="Aktualnie aktywny semestr" style="color:#fbbf24;"><i class="bi bi-star-fill"></i></span>
                    @endif
                </td>
                <td>{{ $s->rok_akademicki ?? '—' }}</td>
                <td>{{ $s->data_rozpoczecia ? $s->data_rozpoczecia->format('d.m.Y') : '—' }}</td>
                <td>{{ $s->data_zakonczenia ? $s->data_zakonczenia->format('d.m.Y') : '—' }}</td>
                <td>
                    @if($s->czy_zarchiwizowany)
                        <span class="badge" style="background:#475569;color:#cbd5e1;">Zarchiwizowany</span>
                    @elseif($s->czy_aktywny)
                        <span class="badge" style="background:#10b981;color:#ffffff;"><i class="bi bi-check-circle"></i> Aktywny</span>
                    @else
                        <span class="badge" style="background:#334155;color:#94a3b8;">Nieaktywny</span>
                    @endif
                </td>
                <td>
                    @if(!$s->czy_aktywny && !$s->czy_zarchiwizowany)
                        <form action="{{ route('semestry.aktywuj', $s->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-info btn-sm" title="Ustaw ten semestr jako domyślny aktywny">
                                <i class="bi bi-star"></i> Aktywuj
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('semestry.edit', $s->id) }}" class="btn btn-warning btn-sm">Edytuj</a>
                    <form action="{{ route('semestry.destroy', $s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Czy na pewno chcesz usunąć ten semestr?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Usuń</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4" style="color:#64748b;">
                    Brak semestrów. Kliknij "Dodaj semestr", aby utworzyć pierwszy semestr.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
