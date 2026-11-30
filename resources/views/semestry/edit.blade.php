@extends('layouts.app')
@section('title', 'Edytuj semestr')
@section('breadcrumb', 'Semestry / Edytuj')
@section('content')

<div class="page-title">Edytuj semestr</div>
<div class="page-subtitle">Zaktualizuj dane semestru akademickiego</div>

<div class="page-toolbar">
    <a href="{{ route('semestry.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Powrót
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3" style="background:rgba(239,68,68,.15);border:1px solid #ef4444;color:#fca5a5;border-radius:8px;">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="form-card">
    <form action="{{ route('semestry.update', $semestr->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nazwa semestru <span class="text-danger">*</span></label>
            <input type="text" name="nazwa" class="form-control" value="{{ old('nazwa', $semestr->nazwa) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Rok akademicki</label>
            <input type="text" name="rok_akademicki" class="form-control" value="{{ old('rok_akademicki', $semestr->rok_akademicki) }}">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Data rozpoczęcia</label>
                <input type="date" name="data_rozpoczecia" class="form-control" value="{{ old('data_rozpoczecia', $semestr->data_rozpoczecia ? $semestr->data_rozpoczecia->format('Y-m-d') : '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Data zakończenia</label>
                <input type="date" name="data_zakonczenia" class="form-control" value="{{ old('data_zakonczenia', $semestr->data_zakonczenia ? $semestr->data_zakonczenia->format('Y-m-d') : '') }}">
            </div>
        </div>

        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="czy_aktywny" id="czy_aktywny" value="1" {{ old('czy_aktywny', $semestr->czy_aktywny) ? 'checked' : '' }}>
            <label class="form-check-label" for="czy_aktywny" style="color:#cbd5e1;">
                Ustaw jako aktualnie aktywny semestr
            </label>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="czy_zarchiwizowany" id="czy_zarchiwizowany" value="1" {{ old('czy_zarchiwizowany', $semestr->czy_zarchiwizowany) ? 'checked' : '' }}>
            <label class="form-check-label" for="czy_zarchiwizowany" style="color:#94a3b8;">
                Zarchiwizuj semestr (zakończony)
            </label>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-lg"></i> Zapisz zmiany
        </button>
    </form>
</div>

@endsection
