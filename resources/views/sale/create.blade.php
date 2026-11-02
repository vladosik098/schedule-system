@extends('layouts.app')
@section('title', 'Dodaj salę')
@section('breadcrumb', 'Sale / Dodaj')
@section('content')

<div class="page-title">Dodaj salę</div>
<div class="page-subtitle">Dodaj nową salę lub pomieszczenie</div>

<div class="page-toolbar">
    <a href="{{ route('sale.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
</div>

<div class="form-card">
    <form action="{{ route('sale.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="form-label">Nazwa</label>
            <input type="text" name="nazwa" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Budynek</label>
            <input type="text" name="budynek" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Pojemność</label>
            <input type="number" name="pojemnosc" class="form-control" required>
        </div>
        <button class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
    </form>
</div>
@endsection