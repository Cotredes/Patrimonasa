@extends('layouts.app', ['title' => 'Inicio'])

@section('content')
{{-- 1. Saludo y buscador: lo primero que se ve. --}}
<section class="rounded-3xl bg-[#e8f0e9] px-5 py-7 sm:px-10 sm:py-10">
    <h1 class="text-3xl font-bold tracking-tight sm:text-5xl">Hola, {{ Str::before(auth()->user()->name, ' ') }} 👋</h1>
    <p class="mt-2 text-lg text-[#426056] sm:text-xl">¿Qué necesitas encontrar?</p>
    <form action="{{ route('home') }}" class="mt-5 flex max-w-3xl gap-3 mobile-stack" role="search">
        <label class="relative block flex-1">
            <span class="sr-only">Buscar en todo Patrimonasa</span>
            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-xl" aria-hidden="true">🔍</span>
            <input class="field !min-h-[3.6rem] !pl-12 text-lg" type="search" name="q" value="{{ $query }}" placeholder="Escribe: casa, seguro, ITV, escrituras…" autocomplete="off">
        </label>
        <button class="primary-button !min-h-[3.6rem] px-7 text-lg" type="submit">Buscar</button>
    </form>
</section>

@if($results !== null)
    {{-- 2a. Con búsqueda: solo los resultados, justo debajo del buscador. --}}
    <section class="mt-8" aria-label="Resultados de búsqueda">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="section-title">Resultados para «{{ $query }}»</h2>
            <a class="soft-button" href="{{ route('home') }}">✕ Borrar búsqueda</a>
        </div>

        @if($results['assets']->isEmpty() && $results['documents']->isEmpty())
            <div class="paper-card mt-5 p-8 text-center">
                <div class="text-5xl" aria-hidden="true">🤔</div>
                <h3 class="mt-3 text-xl font-bold">No hemos encontrado «{{ $query }}»</h3>
                <p class="mt-2 muted">Prueba con otra palabra más corta, por ejemplo «casa» en lugar de «casa del pueblo».</p>
            </div>
        @else
            @if($results['assets']->isNotEmpty())
                <h3 class="mt-6 text-lg font-bold">📦 Bienes ({{ $results['assets']->count() }})</h3>
                <div class="mt-3 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($results['assets'] as $asset)
                        @include('partials.asset-card', ['asset' => $asset])
                    @endforeach
                </div>
            @endif
            @if($results['documents']->isNotEmpty())
                <h3 class="mt-8 text-lg font-bold">📄 Documentos ({{ $results['documents']->count() }})</h3>
                <div class="paper-card mt-3 divide-y divide-[#edf0ea]">
                    @foreach($results['documents'] as $document)
                        @include('partials.document-row', ['document' => $document, 'showAsset' => true])
                    @endforeach
                </div>
            @endif
        @endif
    </section>
@else
    {{-- 2b. Sin búsqueda: avisos urgentes, botones grandes y tus bienes. --}}
    @php $urgent = $reminders->filter->isUrgent(); @endphp
    @if($urgent->isNotEmpty())
        <a href="{{ route('reminders.index') }}" class="mt-6 flex items-center gap-4 rounded-2xl border-2 border-[#f0c79a] bg-[#fff6e8] p-5 hover:bg-[#fff0d9]">
            <span class="text-3xl" aria-hidden="true">🔔</span>
            <span class="min-w-0 flex-1">
                <strong class="block text-lg text-[#7a3f10]">{{ $urgent->count() === 1 ? 'Tienes 1 fecha cerca' : "Tienes {$urgent->count()} fechas cerca" }}</strong>
                <span class="block truncate text-[#8a4a12]">{{ $urgent->first()->title }} · {{ $urgent->first()->whenLabel() }}@if($urgent->count() > 1) y {{ $urgent->count() - 1 }} más @endif</span>
            </span>
            <span class="text-xl text-[#8a4a12]" aria-hidden="true">→</span>
        </a>
    @endif

    <section class="mt-7" aria-label="¿Qué quieres hacer?">
        <h2 class="section-title">¿Qué quieres hacer?</h2>
        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('assets.create') }}" class="action-tile is-primary">
                <span class="tile-emoji" aria-hidden="true">🏠</span><span>Añadir un bien<small>Casa, coche, terreno…</small></span>
            </a>
            <a href="{{ route('documents.create') }}" class="action-tile">
                <span class="tile-emoji" aria-hidden="true">📄</span><span>Guardar un papel<small>Escrituras, seguros, recibos…</small></span>
            </a>
            <a href="{{ route('documents.all') }}" class="action-tile">
                <span class="tile-emoji" aria-hidden="true">🗂️</span><span>Ver todos los papeles<small>{{ $counts['documents'] }} guardados</small></span>
            </a>
            <a href="{{ route('reminders.index') }}#nuevo" class="action-tile">
                <span class="tile-emoji" aria-hidden="true">🔔</span><span>Apuntar una fecha<small>ITV, seguros, pagos…</small></span>
            </a>
        </div>
    </section>

    <section class="mt-10" aria-label="Tus bienes">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <h2 class="section-title">Tus bienes <span class="text-lg font-semibold muted">({{ $counts['assets'] }})</span></h2>
            @if($counts['assets'] > 0)<a class="soft-button" href="{{ route('assets.index') }}">Ver todos →</a>@endif
        </div>

        @if($assets->isEmpty())
            <div class="paper-card mt-4 p-8 text-center">
                <div class="text-5xl" aria-hidden="true">🏠</div>
                <h3 class="mt-3 text-xl font-bold">Todavía no hay bienes</h3>
                <p class="mx-auto mt-2 max-w-md muted">Empieza por uno. Solo hace falta un nombre y elegir qué es.</p>
                <a class="primary-button mt-5" href="{{ route('assets.create') }}">＋ Añadir mi primer bien</a>
            </div>
        @else
            <div class="chip-row mt-4" role="group" aria-label="Ver bienes por tipo">
                @foreach($categories as $category)
                    @if($category->assets_count > 0)
                        <a class="chip" href="{{ route('assets.index', ['category' => $category->id]) }}">{{ $category->emoji }} {{ $category->name }} <span class="chip-count">{{ $category->assets_count }}</span></a>
                    @endif
                @endforeach
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($assets as $asset)
                    @include('partials.asset-card', ['asset' => $asset])
                @endforeach
            </div>
            @if($counts['assets'] > $assets->count())
                <div class="mt-5 text-center"><a class="soft-button" href="{{ route('assets.index') }}">Ver los {{ $counts['assets'] }} bienes →</a></div>
            @endif
        @endif
    </section>

    @if($reminders->isNotEmpty())
        <section class="mt-10" aria-label="Próximas fechas">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="section-title">Próximas fechas</h2>
                <a class="soft-button" href="{{ route('reminders.index') }}">Ver todas →</a>
            </div>
            <div class="paper-card mt-4 divide-y divide-[#edf0ea]">
                @foreach($reminders as $reminder)
                    <a href="{{ $reminder->asset ? route('assets.show', $reminder->asset) : route('reminders.index') }}" class="flex items-center gap-4 p-4 hover:bg-[#f7faf5]">
                        <span class="text-2xl" aria-hidden="true">{{ $reminder->isUrgent() ? '⏰' : '📅' }}</span>
                        <span class="min-w-0 flex-1">
                            <strong class="block">{{ $reminder->title }}</strong>
                            <span class="text-sm muted">{{ $reminder->due_date->translatedFormat('j \d\e F') }}@if($reminder->asset) · {{ $reminder->asset->name }}@endif</span>
                        </span>
                        <span class="badge {{ $reminder->due_date->isPast() && ! $reminder->due_date->isToday() ? 'is-danger' : ($reminder->isUrgent() ? 'is-warn' : '') }}">{{ $reminder->whenLabel() }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if($counts['archived'] > 0 || $counts['trash'] > 0)
        <section class="mt-10 flex flex-wrap gap-3 border-t border-[#e5e7df] pt-6" aria-label="Otras opciones">
            @if($counts['archived'] > 0)<a class="quiet-button ring-1 ring-[#e5e7df]" href="{{ route('assets.index', ['archivados' => 1]) }}">🗄️ Bienes archivados ({{ $counts['archived'] }})</a>@endif
            @if($counts['trash'] > 0)<a class="quiet-button ring-1 ring-[#e5e7df]" href="{{ route('trash.index') }}">🗑️ Papelera ({{ $counts['trash'] }})</a>@endif
        </section>
    @endif
@endif
@endsection
