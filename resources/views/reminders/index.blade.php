@extends('layouts.app', ['title' => 'Recordatorios'])

@section('content')
@include('partials.back', ['fallback' => route('home'), 'label' => 'Volver al inicio'])

<h1 class="text-3xl font-bold sm:text-4xl">🔔 Fechas para recordar</h1>
<p class="mt-2 max-w-2xl text-lg muted">ITV, seguros, pagos… Apúntalos aquí y te saldrán en el inicio cuando se acerquen.</p>

@php
    $pending = $reminders->where('completed', false);
    $done = $reminders->where('completed', true);
@endphp

<div class="mt-7 grid gap-6 lg:grid-cols-[.85fr_1.15fr]">
    <form id="nuevo" method="POST" action="{{ route('reminders.store') }}" class="paper-card h-fit scroll-mt-24 space-y-4 p-5 sm:p-7">
        @csrf
        <h2 class="text-xl font-bold">＋ Apuntar una fecha</h2>
        <label class="block"><span class="label">¿Qué hay que recordar?</span><input class="field" name="title" value="{{ old('title') }}" placeholder="Ej.: Pasar la ITV del coche" required></label>
        <label class="block"><span class="label">¿Qué día?</span><input class="field" type="date" name="due_date" value="{{ old('due_date') }}" required></label>
        <label class="block"><span class="label">¿De qué bien? (si es de alguno)</span>
            <select class="field" name="asset_id">
                <option value="">De ninguno en concreto</option>
                @foreach($assets as $asset)<option value="{{ $asset->id }}" @selected(old('asset_id') == $asset->id)>{{ $asset->name }}</option>@endforeach
            </select>
        </label>
        <button class="primary-button w-full text-lg" type="submit">✓ Guardar</button>
    </form>

    <div>
        <h2 class="section-title">Pendientes <span class="text-lg font-semibold muted">({{ $pending->count() }})</span></h2>
        <div class="paper-card mt-4 divide-y divide-[#edf0ea]">
            @forelse($pending as $reminder)
                @php $late = $reminder->due_date->isPast() && ! $reminder->due_date->isToday(); @endphp
                <div class="list-row">
                    <span class="text-2xl" aria-hidden="true">{{ $late ? '⚠️' : ($reminder->isUrgent() ? '⏰' : '📅') }}</span>
                    <div class="min-w-0 flex-1">
                        <strong class="block text-lg">{{ $reminder->title }}</strong>
                        <p class="mt-1 flex flex-wrap items-center gap-1.5 text-sm">
                            <span class="badge {{ $late ? 'is-danger' : ($reminder->isUrgent() ? 'is-warn' : '') }}">{{ $reminder->whenLabel() }}</span>
                            <span class="muted">{{ $reminder->due_date->translatedFormat('j \d\e F \d\e Y') }}</span>
                            @if($reminder->asset)<a class="font-semibold underline" href="{{ route('assets.show', $reminder->asset) }}">{{ $reminder->asset->name }}</a>@endif
                        </p>
                    </div>
                    <div class="list-row-actions">
                        <form method="POST" action="{{ route('reminders.toggle', $reminder) }}">@csrf<button class="soft-button w-full" type="submit">✓ Hecho</button></form>
                        <form method="POST" action="{{ route('reminders.delete', $reminder) }}" onsubmit="return confirm('El recordatorio se borra para siempre. ¿Continuar?')">@csrf @method('DELETE')<button class="quiet-button danger-button w-full" type="submit" aria-label="Borrar «{{ $reminder->title }}»">🗑️ Borrar</button></form>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center">
                    <div class="text-5xl" aria-hidden="true">😌</div>
                    <h3 class="mt-3 text-xl font-bold">Nada pendiente</h3>
                    <p class="mt-2 muted">Cuando haya una fecha importante, apúntala a la izquierda.</p>
                </div>
            @endforelse
        </div>

        @if($done->isNotEmpty())
            <details class="mt-6">
                <summary class="cursor-pointer font-bold text-[#426056]">Ya hechas ({{ $done->count() }})</summary>
                <div class="paper-card mt-3 divide-y divide-[#edf0ea]">
                    @foreach($done as $reminder)
                        <div class="list-row opacity-70">
                            <div class="min-w-0 flex-1">
                                <strong class="block line-through">{{ $reminder->title }}</strong>
                                <p class="mt-1 text-sm muted">{{ $reminder->due_date->format('d/m/Y') }}@if($reminder->asset) · {{ $reminder->asset->name }}@endif</p>
                            </div>
                            <div class="list-row-actions">
                                <form method="POST" action="{{ route('reminders.toggle', $reminder) }}">@csrf<button class="soft-button w-full" type="submit">↩️ Reabrir</button></form>
                                <form method="POST" action="{{ route('reminders.delete', $reminder) }}" onsubmit="return confirm('El recordatorio se borra para siempre. ¿Continuar?')">@csrf @method('DELETE')<button class="quiet-button danger-button w-full" type="submit" aria-label="Borrar «{{ $reminder->title }}»">🗑️ Borrar</button></form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </details>
        @endif
    </div>
</div>
@endsection
