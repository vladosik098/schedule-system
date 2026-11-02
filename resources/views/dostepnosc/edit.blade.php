@extends('layouts.app')
@section('title', 'Edytuj dostępność')
@section('breadcrumb', 'Wykładowcy / Dostępność / Edytuj')
@section('content')

<div class="page-title">Edytuj dostępność</div>
<div class="page-subtitle">Zmień termin dostępności</div>

<div class="form-card">
    <form action="{{ route('dostepnosc.update', $dostepnosc->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="form-label">Dzień</label>
            <input type="text" name="dzien" value="{{ $dostepnosc->dzien }}" class="form-control">
        </div>
        <div class="mb-4">
            <label class="form-label">Od</label>
            <input type="time" name="od" value="{{ $dostepnosc->od }}" class="form-control">
        </div>
        <div class="mb-4">
            <label class="form-label">Do</label>
            <input type="time" name="do" value="{{ $dostepnosc->do }}" class="form-control">
        </div>
        <button class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
    </form>
</div>
@endsection