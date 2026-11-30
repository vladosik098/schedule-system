@extends('layouts.app')
@section('title', 'Edytuj przedmiot')
@section('breadcrumb', 'Przedmioty / Edytuj')
@section('content')

<div class="page-title">Edytuj przedmiot</div>
<div class="page-subtitle">Zmień dane zajęć</div>

<div class="page-toolbar">
    <a href="{{ route('przedmioty.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
</div>

@if(session('error'))
<div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle"></i> {{ session('error') }}</div>
@endif

<div class="form-card">
    <form action="{{ route('przedmioty.update', $przedmiot->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label">Nazwa przedmiotu</label>
                <input type="text" name="nazwa" class="form-control" value="{{ $przedmiot->nazwa }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Typ zajęć</label>
                <select name="typ" class="form-control">
                    <option value="Wykład" {{ $przedmiot->typ == 'Wykład' ? 'selected' : '' }}>Wykład</option>
                    <option value="Laboratorium" {{ $przedmiot->typ == 'Laboratorium' ? 'selected' : '' }}>Laboratorium</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Grupa</label>
                <select name="grupa_id" class="form-control">
                    @foreach($grupy as $g)
                        <option value="{{ $g->id }}" {{ $przedmiot->grupa_id == $g->id ? 'selected' : '' }}>{{ $g->nazwa }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Dzień</label>
                <select name="dzien" class="form-control">
                    <option value="Poniedziałek" {{ $przedmiot->dzien == 'Poniedziałek' ? 'selected' : '' }}>Poniedziałek</option>
                    <option value="Wtorek" {{ $przedmiot->dzien == 'Wtorek' ? 'selected' : '' }}>Wtorek</option>
                    <option value="Środa" {{ $przedmiot->dzien == 'Środa' ? 'selected' : '' }}>Środa</option>
                    <option value="Czwartek" {{ $przedmiot->dzien == 'Czwartek' ? 'selected' : '' }}>Czwartek</option>
                    <option value="Piątek" {{ $przedmiot->dzien == 'Piątek' ? 'selected' : '' }}>Piątek</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Od</label>
                <input type="time" name="od" class="form-control" value="{{ $przedmiot->od }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Do</label>
                <input type="time" name="do" class="form-control" value="{{ $przedmiot->do }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Wykładowca</label>
                <select name="wykladowca_id" class="form-control">
                    @foreach($wykladowcy as $w)
                        <option value="{{ $w->id }}" {{ $przedmiot->wykladowca_id == $w->id ? 'selected' : '' }}>{{ $w->imie }} {{ $w->nazwisko }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Sala</label>
                <select name="sala_id" class="form-control">
                    @foreach($sale as $s)
                        <option value="{{ $s->id }}" {{ $przedmiot->sala_id == $s->id ? 'selected' : '' }}>{{ $s->nazwa }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kierunek</label>
                <select name="kierunek_id" class="form-control">
                    @foreach($kierunki as $k)
                        <option value="{{ $k->id }}" {{ $przedmiot->kierunek_id == $k->id ? 'selected' : '' }}>{{ $k->nazwa }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Semestr</label>
                <select name="semestr_id" class="form-control">
                    <option value="">— Brak (bez przypisania) —</option>
                    @foreach($semestry as $sem)
                        <option value="{{ $sem->id }}" {{ $przedmiot->semestr_id == $sem->id ? 'selected' : '' }}>
                            {{ $sem->nazwa }} {{ $sem->rok_akademicki ? '(' . $sem->rok_akademicki . ')' : '' }} {{ $sem->czy_aktywny ? '★ (Aktywny)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz zmiany</button>
        </div>
    </form>
</div>
@endsection