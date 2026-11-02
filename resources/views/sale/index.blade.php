@extends('layouts.app')
@section('title', 'Sale')
@section('breadcrumb', 'Sale')
@section('content')

<div class="page-title">Lista sal</div>
<div class="page-subtitle">Zarządzaj salami i pomieszczeniami</div>

<div class="page-toolbar">
    <a href="{{ route('sale.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Dodaj salę</a>
</div>

<div class="dark-card p-0" style="overflow:hidden;">
    <table class="dark-table">
        <thead>
            <tr>
                <th>Nazwa</th>
                <th>Budynek</th>
                <th>Pojemność</th>
                <th style="width:240px;">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale as $s)
            <tr>
                <td>{{ $s->nazwa }}</td>
                <td>{{ $s->budynek }}</td>
                <td>{{ $s->pojemnosc }}</td>
                <td>
                    <a href="{{ route('sale.plan', $s->id) }}" class="btn btn-info btn-sm">Plan sali</a>
                    <a href="{{ route('sale.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('sale.destroy', $s->id) }}" method="POST" style="display:inline;">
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