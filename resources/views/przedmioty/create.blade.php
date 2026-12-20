@extends('layouts.app')
@section('title', 'Dodaj przedmiot')
@section('breadcrumb', 'Przedmioty / Dodaj')
@section('content')

<div class="page-title">Dodaj przedmiot</div>
<div class="page-subtitle">Zaplanuj nowe zajęcia</div>

<div class="page-toolbar">
    <a href="{{ route('przedmioty.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
</div>

@if(session('error'))
<div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle"></i> {{ session('error') }}</div>
@endif

<div class="form-card">
    <form action="{{ route('przedmioty.store') }}" method="POST">
        @csrf
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label">Nazwa przedmiotu</label>
                <input type="text" name="nazwa" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Typ zajęć</label>
                <select name="typ" class="form-control">
                    <option value="Wykład">Wykład</option>
                    <option value="Laboratorium">Laboratorium</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Grupa</label>
                <select name="grupa_id" id="grupa_select" class="form-control" onchange="checkCapacity()">
                    @foreach($grupy as $g)
                        <option value="{{ $g->id }}" data-studenci="{{ $g->liczba_studentow ?? '' }}">
                            {{ $g->nazwa }} {{ $g->liczba_studentow ? '(' . $g->liczba_studentow . ' os.)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Dzień</label>
                <select name="dzien" class="form-control">
                    <option value="Poniedziałek">Poniedziałek</option>
                    <option value="Wtorek">Wtorek</option>
                    <option value="Środa">Środa</option>
                    <option value="Czwartek">Czwartek</option>
                    <option value="Piątek">Piątek</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Od</label>
                <input type="time" name="od" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Do</label>
                <input type="time" name="do" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Wykładowca</label>
                <select name="wykladowca_id" class="form-control">
                    @foreach($wykladowcy as $w)
                        <option value="{{ $w->id }}">{{ $w->imie }} {{ $w->nazwisko }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Sala</label>
                <select name="sala_id" id="sala_select" class="form-control" onchange="checkCapacity()">
                    @foreach($sale as $s)
                        <option value="{{ $s->id }}" data-pojemnosc="{{ $s->pojemnosc ?? '' }}">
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
                        <option value="{{ $k->id }}">{{ $k->nazwa }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Semestr</label>
                <select name="semestr_id" class="form-control">
                    <option value="">— Brak (bez przypisania) —</option>
                    @foreach($semestry as $sem)
                        <option value="{{ $sem->id }}" {{ $sem->czy_aktywny ? 'selected' : '' }}>
                            {{ $sem->nazwa }} {{ $sem->rok_akademicki ? '(' . $sem->rok_akademicki . ')' : '' }} {{ $sem->czy_aktywny ? '★ (Aktywny)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Status zajęć</label>
                <select name="status" id="status_select" class="form-control" onchange="toggleZastepca()">
                    <option value="Normalne">Normalne</option>
                    <option value="Zastępstwo">Zastępstwo</option>
                    <option value="Odwołane">Odwołane</option>
                </select>
            </div>
            <div class="col-md-6" id="zastepca_wrap" style="display:none;">
                <label class="form-label">Wykładowca zastępczy</label>
                <select name="zastepca_id" class="form-control">
                    <option value="">— Wybierz zastępcę —</option>
                    @foreach($wykladowcy as $w)
                        <option value="{{ $w->id }}">{{ $w->imie }} {{ $w->nazwisko }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Uwagi (opcjonalnie)</label>
                <input type="text" name="uwagi" class="form-control" placeholder="np. Powód odwołania lub zastępstwa">
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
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