@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Adaugă Eveniment</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('events.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Titlu</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Descriere</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Data</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Ora</label>
            <input type="text" name="time" class="form-control" placeholder="HH:mm" pattern="[0-9]{2}:[0-9]{2}">
        </div>
        <div class="mb-3">
            <label>Locație</label>
            <input type="text" name="location" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Adaugă</button>
    </form>
</div>
@endsection