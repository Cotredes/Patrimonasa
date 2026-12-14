@extends('layouts.app', ['title' => 'Añadir'])

@section('content')
<div class="mx-auto max-w-2xl">
    <h1 class="text-3xl font-bold sm:text-4xl">¿Qué quieres añadir?</h1>
    <p class="mt-2 text-lg muted">Toca una opción.</p>

    <div class="mt-7 grid gap-4">
        <a href="{{ route('assets.create') }}" class="action-tile is-primary">
            <span class="tile-emoji" aria-hidden="true">🏠</span>
            <span>Un bien nuevo<small>Una casa, un terreno, un coche, un garaje…</small></span>
        </a>
        <a href="{{ route('documents.create') }}" class="action-tile">
            <span class="tile-emoji" aria-hidden="true">📄</span>
            <span>Un papel o documento<small>Escrituras, seguros, recibos, ITV… también fotos de papeles</small></span>
        </a>
        <a href="{{ route('reminders.index') }}#nuevo" class="action-tile">
            <span class="tile-emoji" aria-hidden="true">🔔</span>
            <span>Una fecha para recordar<small>Una ITV, un seguro que vence, un pago…</small></span>
        </a>
    </div>
</div>
@endsection
