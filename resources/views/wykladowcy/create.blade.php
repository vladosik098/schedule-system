@extends('layouts.app')
@section('title', 'Dodaj wykładowcę')
@section('breadcrumb', 'Wykładowcy / Dodaj')
@section('content')

<div class="page-title">Dodaj wykładowcę</div>
<div class="page-subtitle">Uzupełnij dane nowego wykładowcy</div>

<div class="page-toolbar">
    <a href="{{ route('wykladowcy.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
</div>

<div class="form-card">
    <form action="{{ route('wykladowcy.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="form-label">Imię</label>
            <input type="text" name="imie" class="form-control">
        </div>
        <div class="mb-4">
            <label class="form-label">Nazwisko</label>
            <input type="text" name="nazwisko" class="form-control">
        </div>
        <div class="mb-4">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <button class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
    </form>
</div>
@endsection