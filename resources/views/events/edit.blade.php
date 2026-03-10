@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Editează Eveniment</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('events.update', $event) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Titlu</label>
            <input type="text" name="title" class="form-control" value="{{ $event->title }}" required>
        </div>
        <div class="mb-3">
            <label>Descriere</label>
            <textarea name="description" class="form-control">{{ $event->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Data</label>
            <input type="date" name="date" class="form-control" value="{{ $event->date }}" required>
        </div>
        <div class="mb-3">
            <label>Ora</label>
            <input type="text" name="time" class="form-control" placeholder="HH:mm" pattern="[0-9]{2}:[0-9]{2}" value="{{ $event->time }}">
        </div>
        <div class="mb-3">
            <label>Locație</label>
            <input type="text" name="location" class="form-control" value="{{ $event->location }}">
        </div>
        <button type="submit" class="btn btn-primary">Actualizează</button>
    </form>
</div>
@endsection