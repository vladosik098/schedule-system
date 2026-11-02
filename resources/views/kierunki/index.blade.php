@extends('layouts.app')
@section('title', 'Kierunki')
@section('breadcrumb', 'Kierunki')
@section('content')

<div class="page-title">Lista kierunków</div>
<div class="page-subtitle">Zarządzaj kierunkami studiów</div>

<div class="page-toolbar">
    <a href="{{ route('kierunki.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Dodaj kierunek
    </a>
</div>

<div class="dark-card p-0" style="overflow:hidden;">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Nazwa</th>
                <th style="width:160px;">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kierunki as $k)
            <tr>
                <td>{{ $k->nazwa }}</td>
                <td>
                    <a href="{{ route('kierunki.edit', $k->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('kierunki.destroy', $k->id) }}" method="POST" style="display:inline;">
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