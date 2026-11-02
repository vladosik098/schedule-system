@extends('layouts.app')
@section('title', 'Dodaj dostępność')
@section('breadcrumb', 'Wykładowcy / Dostępność / Dodaj')
@section('content')

<div class="page-title">Dostępność: {{ $wykladowca->imie }} {{ $wykladowca->nazwisko }}</div>
<div class="page-subtitle">Dodaj nowy termin dostępności</div>

<div class="form-card">
    <form action="{{ route('dostepnosc.store') }}" method="POST">
        @csrf
        <input type="hidden" name="wykladowca_id" value="{{ $wykladowca->id }}">
        <div class="mb-4">
            <label class="form-label">Dzień</label>
            <select name="dzien" class="form-control">
                <option>Poniedziałek</option>
                <option>Wtorek</option>
                <option>Środa</option>
                <option>Czwartek</option>
                <option>Piątek</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label">Od</label>
            <input type="time" name="od" class="form-control">
        </div>
        <div class="mb-4">
            <label class="form-label">Do</label>
            <input type="time" name="do" class="form-control">
        </div>
        <button class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
    </form>
</div>
@endsection