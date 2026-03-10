@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Evenimente</h1>
    <a href="{{ route('events.create') }}" class="btn btn-primary mb-3">Adaugă Eveniment</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titlu</th>
                <th>Descriere</th>
                <th>Data</th>
                <th>Ora</th>
                <th>Locație</th>
                <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
                <tr>
                    <td>{{ $event->id }}</td>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->description }}</td>
                    <td>{{ $event->date }}</td>
                    <td>{{ $event->time }}</td>
                    <td>{{ $event->location }}</td>
                    <td>
                        <a href="{{ route('events.edit', $event) }}" class="btn btn-warning btn-sm">Editează</a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Șterge</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Nu există evenimente.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection