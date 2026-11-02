@extends('layouts.app')
@section('title', 'Edytuj salę')
@section('breadcrumb', 'Sale / Edytuj')
@section('content')

<div class="page-title">Edytuj salę</div>
<div class="page-subtitle">Zmień dane sali</div>

<div class="page-toolbar">
    <a href="{{ route('sale.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
</div>

<div class="form-card">
    <form action="{{ route('sale.update', $sala->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="form-label">Nazwa</label>
            <input type="text" name="nazwa" value="{{ $sala->nazwa }}" class="form-control">
        </div>
        <div class="mb-4">
            <label class="form-label">Budynek</label>
            <input type="text" name="budynek" value="{{ $sala->budynek }}" class="form-control">
        </div>
        <div class="mb-4">
            <label class="form-label">Pojemność</label>
            <input type="number" name="pojemnosc" value="{{ $sala->pojemnosc }}" class="form-control">
        </div>
        <button class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
    </form>
</div>
@endsection