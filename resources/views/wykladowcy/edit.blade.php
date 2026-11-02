@extends('layouts.app')
@section('title', 'Edytuj wykładowcę')
@section('breadcrumb', 'Wykładowcy / Edytuj')
@section('content')

<div class="page-title">Edytuj wykładowcę</div>
<div class="page-subtitle">Zmień dane wykładowcy</div>

<div class="page-toolbar">
    <a href="{{ route('wykladowcy.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
</div>

<div class="form-card">
    <form action="{{ route('wykladowcy.update', $wykladowca->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="form-label">Imię</label>
            <input type="text" name="imie" class="form-control" value="{{ $wykladowca->imie }}">
        </div>
        <div class="mb-4">
            <label class="form-label">Nazwisko</label>
            <input type="text" name="nazwisko" class="form-control" value="{{ $wykladowca->nazwisko }}">
        </div>
        <div class="mb-4">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $wykladowca->email }}">
        </div>
        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
    </form>
</div>
@endsection