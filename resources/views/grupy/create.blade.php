@extends('layouts.app')
@section('title', 'Dodaj grupę')
@section('breadcrumb', 'Grupy / Dodaj')
@section('content')

<div class="page-title">Dodaj grupę</div>
<div class="page-subtitle">Utwórz nową grupę studencką</div>

<div class="page-toolbar">
    <a href="{{ route('grupy.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
</div>

<div class="form-card">
    <form action="{{ route('grupy.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="form-label">Nazwa grupy</label>
            <input type="text" name="nazwa" class="form-control">
        </div>
        <div class="mb-4">
            <label class="form-label">Kierunek</label>
            <select name="kierunek_id" class="form-control">
                @foreach($kierunki as $k)
                    <option value="{{ $k->id }}">{{ $k->nazwa }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label">Liczba studentów</label>
            <input type="number" name="liczba_studentow" min="1" class="form-control" placeholder="np. 25">
        </div>
        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
    </form>
</div>
@endsection