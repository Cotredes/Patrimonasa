@extends('layouts.app', ['title' => 'Documentos'])

@section('content')
@include('partials.back', ['fallback' => route('home'), 'label' => 'Volver al inicio'])

<div class="page-head">
    <div>
        <h1 class="text-3xl font-bold sm:text-4xl">📄 Documentos</h1>
        <p class="mt-2 text-lg muted">Todos los papeles guardados. Toca uno para verlo.</p>
    </div>
    <a class="primary-button" href="{{ route('documents.create') }}">＋ Guardar un papel</a>
</div>

<form class="mt-6 flex max-w-2xl gap-3 mobile-stack" action="{{ route('documents.all') }}" role="search">
    @if($important)<input type="hidden" name="importantes" value="1">@endif
    <label class="relative block flex-1">
        <span class="sr-only">Buscar documentos</span>
        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg" aria-hidden="true">🔍</span>
        <input class="field !pl-11" type="search" name="q" value="{{ $query }}" placeholder="Buscar: seguro, escritura, nombre del bien…" autocomplete="off">
    </label>
    <button class="soft-button" type="submit">Buscar</button>
</form>

<div class="chip-row mt-5" role="group" aria-label="Filtrar documentos">
    <a class="chip {{ !$important ? 'is-active' : '' }}" href="{{ route('documents.all', array_filter(['q' => $query])) }}">Todos</a>
    <a class="chip {{ $important ? 'is-active' : '' }}" href="{{ route('documents.all', array_filter(['q' => $query, 'importantes' => 1])) }}">⭐ Solo importantes</a>
    @if($query !== '')<a class="chip" href="{{ route('documents.all') }}">✕ Borrar búsqueda</a>@endif
</div>

<div class="paper-card mt-5 divide-y divide-[#edf0ea]">
    @forelse($documents as $document)
        @include('partials.document-row', ['document' => $document, 'showAsset' => true])
    @empty
        <div class="p-10 text-center">
            <div class="text-5xl" aria-hidden="true">📄</div>
            <h2 class="mt-3 text-xl font-bold">{{ $query !== '' ? "No hay papeles con «{$query}»" : 'Todavía no hay papeles' }}</h2>
            <p class="mt-2 muted">{{ $query !== '' ? 'Prueba con otra palabra.' : 'Guarda el primero: escrituras, un seguro, la ITV…' }}</p>
            <a class="primary-button mt-5" href="{{ route('documents.create') }}">＋ Guardar un papel</a>
        </div>
    @endforelse
</div>
@endsection
