@extends('layouts.app')
@section('title', 'Semestry')
@section('breadcrumb', 'Semestry')
@section('content')

<div class="page-title">Lista semestrów</div>
<div class="page-subtitle">Zarządzaj semestrami, aktywnym okresem i archiwum</div>

@if(session('success'))
<div class="alert alert-success mt-3 mb-3" style="background:rgba(16,185,129,.15);border:1px solid #10b981;color:#6ee7b7;border-radius:8px;">
    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3 mt-3 flex-wrap gap-2">
    <div class="d-flex gap-2">
        <a href="{{ route('semestry.index', ['zakladka' => 'biezace']) }}"
           class="btn btn-sm {{ $zakladka !== 'archiwum' ? 'btn-primary' : 'btn-secondary' }}"
           style="border-radius:20px;padding:0.4rem 1rem;">
            <i class="bi bi-calendar-event me-1"></i> Bieżące semestry
            <span class="badge ms-1" style="background:rgba(255,255,255,.2);">{{ $licznikBiezace }}</span>
        </a>
        <a href="{{ route('semestry.index', ['zakladka' => 'archiwum']) }}"
           class="btn btn-sm {{ $zakladka === 'archiwum' ? 'btn-primary' : 'btn-secondary' }}"
           style="border-radius:20px;padding:0.4rem 1rem;">
            <i class="bi bi-archive me-1"></i> Archiwum
            <span class="badge ms-1" style="background:rgba(255,255,255,.2);">{{ $licznikArchiwum }}</span>
        </a>
    </div>

    <div>
        <a href="{{ route('semestry.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Dodaj semestr
        </a>
    </div>
</div>

<div class="dark-card p-0" style="overflow:hidden;">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Nazwa</th>
                <th>Rok akademicki</th>
                <th>Data rozpoczęcia</th>
                <th>Data zakończenia</th>
                <th>Przedmioty</th>
                <th>Status</th>
                <th style="width:320px;">Akcje</th>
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
                    <span class="badge" style="background:rgba(99,102,241,.18);color:#a5b4fc;font-weight:600;">
                        {{ $s->przedmioty_count }} {{ trans_choice('przedmiot|przedmioty|przedmiotów', $s->przedmioty_count) }}
                    </span>
                </td>
                <td>
                    @if($s->czy_zarchiwizowany)
                        <span class="badge" style="background:#475569;color:#cbd5e1;"><i class="bi bi-archive"></i> Zarchiwizowany</span>
                    @elseif($s->czy_aktywny)
                        <span class="badge" style="background:#10b981;color:#ffffff;"><i class="bi bi-check-circle"></i> Aktywny</span>
                    @else
                        <span class="badge" style="background:#334155;color:#94a3b8;">Nieaktywny</span>
                    @endif
                </td>
                <td>
                    @if($s->czy_zarchiwizowany)
                        <form action="{{ route('semestry.przywroc', $s->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm" title="Przywróć semestr z archiwum">
                                <i class="bi bi-arrow-counterclockwise"></i> Przywróć
                            </button>
                        </form>
                    @else
                        @if(!$s->czy_aktywny)
                            <form action="{{ route('semestry.aktywuj', $s->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-info btn-sm" title="Ustaw ten semestr jako domyślny aktywny">
                                    <i class="bi bi-star"></i> Aktywuj
                                </button>
                            </form>
                            <form action="{{ route('semestry.archiwizuj', $s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Czy na pewno chcesz przenieść ten semestr do archiwum?');">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-sm" title="Zarchiwizuj zakończony semestr">
                                    <i class="bi bi-archive"></i> Archiwizuj
                                </button>
                            </form>
                        @endif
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
                <td colspan="7" class="text-center py-5" style="color:#64748b;">
                    @if($zakladka === 'archiwum')
                        <i class="bi bi-archive fs-3 d-block mb-2 text-secondary"></i>
                        Brak zarchiwizowanych semestrów.
                    @else
                        <i class="bi bi-calendar-x fs-3 d-block mb-2 text-secondary"></i>
                        Brak bieżących semestrów. Kliknij "Dodaj semestr", aby utworzyć pierwszy semestr.
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
