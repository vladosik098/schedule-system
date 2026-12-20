@extends('layouts.app')
@section('title', 'Edytuj grupę')
@section('breadcrumb', 'Grupy / Edytuj')
@section('content')

<div class="page-title">Edytuj grupę</div>
<div class="page-subtitle">Zmień dane grupy</div>

<div class="page-toolbar">
    <a href="{{ route('grupy.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Powrót</a>
</div>

<div class="form-card">
    <form action="{{ route('grupy.update', $grupa->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="form-label">Nazwa</label>
            <input type="text" name="nazwa" class="form-control" value="{{ $grupa->nazwa }}">
        </div>
        <div class="mb-4">
            <label class="form-label">Kierunek</label>
            <select name="kierunek_id" class="form-control">
                @foreach($kierunki as $k)
                    <option value="{{ $k->id }}" {{ $k->id == $grupa->kierunek_id ? 'selected' : '' }}>{{ $k->nazwa }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label">Liczba studentów</label>
            <input type="number" name="liczba_studentow" min="1" class="form-control" value="{{ $grupa->liczba_studentow }}" placeholder="np. 25">
        </div>
        <button class="btn btn-success"><i class="bi bi-check-lg"></i> Zapisz</button>
    </form>
</div>
@endsection