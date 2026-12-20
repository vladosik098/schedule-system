@extends('layouts.app')
@section('title', 'Grupy')
@section('breadcrumb', 'Grupy')
@section('content')

<div class="page-title">Grupy</div>
<div class="page-subtitle">Zarządzaj grupami studenckimi</div>

<div class="page-toolbar">
    <a href="{{ route('grupy.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Dodaj grupę
    </a>
</div>

<div class="dark-card p-0" style="overflow:hidden;">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Grupa</th>
                <th>Kierunek</th>
                <th>Liczba studentów</th>
                <th style="width:220px;">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grupy as $g)
            <tr>
                <td>{{ $g->nazwa }}</td>
                <td>{{ $g->kierunek->nazwa }}</td>
                <td>{{ $g->liczba_studentow ?? '—' }}</td>
                <td>
                    <a href="{{ route('grupy.plan', $g->id) }}" class="btn btn-info btn-sm">Plan grupy</a>
                    <a href="{{ route('grupy.edit', $g->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('grupy.destroy', $g->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection