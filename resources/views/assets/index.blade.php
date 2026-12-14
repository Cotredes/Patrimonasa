@extends('layouts.app', ['title' => $archived ? 'Bienes archivados' : 'Mis bienes'])

@section('content')
@include('partials.back', ['fallback' => route('home'), 'label' => 'Volver al inicio'])

<div class="page-head">
    <div>
        <h1 class="text-3xl font-bold sm:text-4xl">{{ $archived ? '🗄️ Bienes archivados' : '📦 Mis bienes' }}</h1>
        <p class="mt-2 text-lg muted">
            @if($archived)
                Bienes que ya no usáis pero que se guardan con todos sus papeles. Ábrelos para recuperarlos.
            @else
                Toca un bien para ver sus papeles, fotos y datos.
            @endif
        </p>
    </div>
    @unless($archived)<a class="primary-button" href="{{ route('assets.create') }}">＋ Añadir un bien</a>@endunless
</div>

<form class="mt-6 flex max-w-2xl gap-3 mobile-stack" action="{{ route('assets.index') }}" role="search">
    @if($selectedCategory)<input type="hidden" name="category" value="{{ $selectedCategory }}">@endif
    @if($archived)<input type="hidden" name="archivados" value="1">@endif
    <label class="relative block flex-1">
        <span class="sr-only">Buscar un bien por su nombre</span>
        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg" aria-hidden="true">🔍</span>
        <input class="field !pl-11" type="search" name="q" value="{{ $query }}" placeholder="Buscar por nombre" autocomplete="off">
    </label>
    <button class="soft-button" type="submit">Buscar</button>
</form>

<div class="chip-row mt-5" role="group" aria-label="Filtrar por tipo">
    <a class="chip {{ !$selectedCategory && !$archived ? 'is-active' : '' }}" href="{{ route('assets.index') }}">Todos</a>
    @foreach($categories as $category)
        <a class="chip {{ (int) $selectedCategory === (int) $category->id ? 'is-active' : '' }}" href="{{ route('assets.index', array_filter(['category' => $category->id, 'archivados' => $archived ? 1 : null])) }}">{{ $category->emoji }} {{ $category->name }}</a>
    @endforeach
    @if($archivedCount > 0 || $archived)
        <a class="chip {{ $archived ? 'is-active' : '' }}" href="{{ route('assets.index', ['archivados' => 1]) }}">🗄️ Archivados <span class="chip-count">{{ $archivedCount }}</span></a>
    @endif
</div>

@if($assets->isEmpty())
    <div class="paper-card mt-6 p-10 text-center">
        <div class="text-5xl" aria-hidden="true">{{ $archived ? '🗄️' : '📦' }}</div>
        <h2 class="mt-3 text-2xl font-bold">
            @if($query !== '') No hay ningún bien llamado «{{ $query }}»
            @elseif($archived) No hay bienes archivados
            @else No hay bienes aquí todavía
            @endif
        </h2>
        @if($query !== '' || $selectedCategory)
            <a class="soft-button mt-5" href="{{ route('assets.index', $archived ? ['archivados' => 1] : []) }}">Ver todos</a>
        @elseif(! $archived)
            <p class="mt-2 muted">Puedes añadir el primero ahora. Solo te pediremos dos cosas.</p>
            <a class="primary-button mt-5" href="{{ route('assets.create') }}">＋ Añadir un bien</a>
        @endif
    </div>
@else
    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($assets as $asset)
            @include('partials.asset-card', ['asset' => $asset])
        @endforeach
    </div>
@endif
@endsection
