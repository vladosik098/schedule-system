@extends('layouts.app')
@section('title', 'Dodaj kierunek')
@section('breadcrumb', 'Kierunki / Dodaj')
@section('content')

<div class="page-title">Dodaj kierunek</div>
<div class="page-subtitle">Utwórz nowy kierunek studiów</div>

<div class="page-toolbar">
    <a href="{{ route('kierunki.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Powrót
    </a>
</div>

<div class="form-card">
    <form action="{{ route('kierunki.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="form-label">Nazwa kierunku</label>
            <input type="text" name="nazwa" class="form-control" placeholder="Informatyka">
        </div>
        <button class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
    </form>
</div>
@endsection