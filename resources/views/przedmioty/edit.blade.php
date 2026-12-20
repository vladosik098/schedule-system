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
                <select name="grupa_id" id="grupa_select" class="form-control" onchange="checkCapacity()">
                    @foreach($grupy as $g)
                        <option value="{{ $g->id }}" data-studenci="{{ $g->liczba_studentow ?? '' }}" {{ $przedmiot->grupa_id == $g->id ? 'selected' : '' }}>
                            {{ $g->nazwa }} {{ $g->liczba_studentow ? '(' . $g->liczba_studentow . ' os.)' : '' }}
                        </option>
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
                <select name="sala_id" id="sala_select" class="form-control" onchange="checkCapacity()">
                    @foreach($sale as $s)
                        <option value="{{ $s->id }}" data-pojemnosc="{{ $s->pojemnosc ?? '' }}" {{ $przedmiot->sala_id == $s->id ? 'selected' : '' }}>
                            {{ $s->nazwa }} {{ $s->pojemnosc ? '(poj. ' . $s->pojemnosc . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                <div id="capacity_warning" class="mt-2" style="display:none;color:#fbbf24;font-size:.82rem;">
                    <i class="bi bi-exclamation-triangle-fill"></i> <span id="capacity_warning_text"></span>
                </div>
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
            <div class="col-md-6">
                <label class="form-label">Status zajęć</label>
                <select name="status" id="status_select" class="form-control" onchange="toggleZastepca()">
                    <option value="Normalne" {{ ($przedmiot->status ?? 'Normalne') == 'Normalne' ? 'selected' : '' }}>Normalne</option>
                    <option value="Zastępstwo" {{ $przedmiot->status == 'Zastępstwo' ? 'selected' : '' }}>Zastępstwo</option>
                    <option value="Odwołane" {{ $przedmiot->status == 'Odwołane' ? 'selected' : '' }}>Odwołane</option>
                </select>
            </div>
            <div class="col-md-6" id="zastepca_wrap" style="display:{{ $przedmiot->status == 'Zastępstwo' ? 'block' : 'none' }};">
                <label class="form-label">Wykładowca zastępczy</label>
                <select name="zastepca_id" class="form-control">
                    <option value="">— Wybierz zastępcę —</option>
                    @foreach($wykladowcy as $w)
                        <option value="{{ $w->id }}" {{ $przedmiot->zastepca_id == $w->id ? 'selected' : '' }}>{{ $w->imie }} {{ $w->nazwisko }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Uwagi (opcjonalnie)</label>
                <input type="text" name="uwagi" class="form-control" value="{{ $przedmiot->uwagi }}" placeholder="np. Powód odwołania lub zastępstwa">
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz zmiany</button>
        </div>
    </form>
</div>
<script>
function toggleZastepca() {
    var status = document.getElementById('status_select').value;
    document.getElementById('zastepca_wrap').style.display = (status === 'Zastępstwo') ? 'block' : 'none';
}
function checkCapacity() {
    var gOpt = document.getElementById('grupa_select').selectedOptions[0];
    var sOpt = document.getElementById('sala_select').selectedOptions[0];
    var studenci = parseInt(gOpt ? gOpt.getAttribute('data-studenci') : '', 10);
    var pojemnosc = parseInt(sOpt ? sOpt.getAttribute('data-pojemnosc') : '', 10);
    var warn = document.getElementById('capacity_warning');
    var warnText = document.getElementById('capacity_warning_text');
    if (studenci && pojemnosc && studenci > pojemnosc) {
        warnText.textContent = 'Uwaga: grupa ma ' + studenci + ' studentów, a sala mieści tylko ' + pojemnosc + ' osób.';
        warn.style.display = 'block';
    } else {
        warn.style.display = 'none';
    }
}
document.addEventListener('DOMContentLoaded', checkCapacity);
</script>
@endsection