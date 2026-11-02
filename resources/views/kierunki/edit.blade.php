@extends('layouts.app')
@section('title', 'Edytuj kierunek')
@section('breadcrumb', 'Kierunki / Edytuj')
@section('content')

<div class="page-title">Edytuj kierunek</div>
<div class="page-subtitle">Zmień dane kierunku</div>

<div class="page-toolbar">
    <a href="{{ route('kierunki.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Powrót
    </a>
</div>

<div class="form-card">
    <form action="{{ route('kierunki.update', $kierunek->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="form-label">Nazwa</label>
            <input type="text" name="nazwa" class="form-control" value="{{ $kierunek->nazwa }}">
        </div>
        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
    </form>
</div>
@endsection