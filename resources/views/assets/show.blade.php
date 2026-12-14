@extends('layouts.app', ['title' => $asset->name])

@section('content')
@include('partials.back', ['fallback' => route('assets.index'), 'label' => 'Volver a Mis bienes'])

@if($asset->archived_at)
    <div class="mb-6 flex flex-wrap items-center gap-4 rounded-2xl border-2 border-[#f0c79a] bg-[#fff6e8] p-5">
        <span class="text-3xl" aria-hidden="true">🗄️</span>
        <p class="min-w-0 flex-1 text-[#7a3f10]"><strong class="block text-lg">Este bien está archivado</strong>No aparece en Mis bienes, pero todo sigue guardado.</p>
        <form method="POST" action="{{ route('assets.unarchive', $asset) }}">@csrf<button class="primary-button" type="submit">↩️ Recuperarlo</button></form>
    </div>
@endif

{{-- Cabecera: foto, nombre y las acciones más usadas, siempre a la vista. --}}
<section class="overflow-hidden rounded-3xl bg-[#e8f0e9]">
    <div class="grid lg:grid-cols-[.8fr_1.2fr]">
        @if($asset->coverPhoto)
            <img class="h-60 w-full object-cover lg:h-full lg:min-h-80" src="{{ route('photos.view', $asset->coverPhoto) }}" alt="Fotografía de {{ $asset->name }}">
        @else
            <label for="photo-input" class="grid min-h-48 cursor-pointer place-items-center bg-[#dcebdd] p-6 text-center hover:bg-[#d2e5d4]">
                <span><span class="block text-7xl" aria-hidden="true">{{ $asset->category->emoji }}</span><span class="mt-2 block font-bold text-[#426056]">📷 Toca para poner una foto</span></span>
            </label>
        @endif
        <div class="p-6 sm:p-9">
            <span class="badge">{{ $asset->category->emoji }} {{ $asset->category->name }}</span>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-5xl">{{ $asset->name }}</h1>
            @if($asset->description)<p class="mt-3 max-w-2xl text-lg muted">{{ $asset->description }}</p>@endif

            <div class="mt-6 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
                <a class="primary-button" href="#anadir-papel" data-open-details="anadir-papel">📄 Añadir papel</a>
                <label for="photo-input" class="soft-button !bg-white ring-1 ring-[#cfe0d2] cursor-pointer">📷 Añadir fotos</label>
                <a class="soft-button !bg-white ring-1 ring-[#cfe0d2]" href="{{ route('assets.edit', $asset) }}">✏️ Editar datos</a>
                <form method="POST" action="{{ route('assets.favorite', $asset) }}" class="contents">@csrf<button class="soft-button !bg-white ring-1 ring-[#cfe0d2]" type="submit" aria-pressed="{{ $asset->is_favorite ? 'true' : 'false' }}">{{ $asset->is_favorite ? '★ Favorito' : '☆ Favorito' }}</button></form>
                @if(!empty($asset->details['map_url']))<a class="soft-button !bg-white ring-1 ring-[#cfe0d2] col-span-2" href="{{ $asset->details['map_url'] }}" target="_blank" rel="noopener">📍 Ver en Google Maps</a>@endif
            </div>
        </div>
    </div>
</section>

<div class="mt-8 grid gap-8 lg:grid-cols-[1.2fr_.8fr]">
    {{-- Papeles --}}
    <section id="documentos" aria-label="Papeles de este bien" class="scroll-mt-24">
        <h2 class="section-title">📄 Papeles <span class="text-lg font-semibold muted">({{ $asset->documents->count() }})</span></h2>

        @if($asset->documents->isNotEmpty())
            <div class="paper-card mt-4 divide-y divide-[#edf0ea]">
                @foreach($asset->documents as $document)
                    @include('partials.document-row', ['document' => $document])
                @endforeach
            </div>
        @endif

        <details id="anadir-papel" class="paper-card mt-4 scroll-mt-24 p-5 sm:p-6" @if($asset->documents->isEmpty() || $errors->has('files') || $errors->has('files.*')) open @endif>
            <summary class="cursor-pointer list-none text-lg font-bold text-[#244f42] [&::-webkit-details-marker]:hidden">
                ＋ Añadir un papel a {{ $asset->name }}
                @if($asset->documents->isEmpty())<span class="mt-1 block text-sm font-normal muted">Escrituras, seguros, manuales… todo lo de este bien.</span>@endif
            </summary>
            <div class="mt-5">@include('partials.document-upload', ['action' => route('documents.store', $asset)])</div>
        </details>
    </section>

    <aside class="space-y-8" aria-label="Datos, fotos y fechas">
        {{-- Datos --}}
        <section aria-label="Datos del bien">
            <div class="flex items-center justify-between gap-3">
                <h2 class="section-title">📋 Datos</h2>
                <a class="quiet-button ring-1 ring-[#e5e7df]" href="{{ route('assets.edit', $asset) }}">✏️ Editar</a>
            </div>
            <div class="paper-card mt-4 p-5">
                @php $readable = $asset->readableDetails(); @endphp
                @if(empty($readable) && empty($asset->notes))
                    <p class="muted">Aún no hay datos. Puedes apuntar la dirección, la matrícula, la referencia catastral…</p>
                    <a class="soft-button mt-3" href="{{ route('assets.edit', $asset) }}">＋ Añadir datos</a>
                @else
                    <dl class="space-y-3">
                        @foreach($readable as $label => $value)
                            <div class="flex justify-between gap-3 border-b border-[#edf0ea] pb-2">
                                <dt class="muted">{{ $label }}</dt>
                                <dd class="text-right font-semibold">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    @if($asset->notes)
                        <h3 class="mt-5 font-bold">📝 Notas</h3>
                        <p class="mt-2 whitespace-pre-line leading-7">{{ $asset->notes }}</p>
                    @endif
                @endif
            </div>
        </section>

        {{-- Fotos --}}
        <section id="fotos" aria-label="Fotos del bien" class="scroll-mt-24">
            <h2 class="section-title">📷 Fotos <span class="text-lg font-semibold muted">({{ $asset->photos->count() }})</span></h2>
            @if($asset->photos->isNotEmpty())
                <div class="mt-4 grid grid-cols-2 gap-3">
                    @foreach($asset->photos as $photo)
                        <div class="overflow-hidden rounded-xl bg-[#eef3ed] ring-1 ring-[#e5e7df]">
                            <a href="{{ route('photos.view', $photo) }}" target="_blank" rel="noopener"><img class="aspect-square w-full object-cover" src="{{ route('photos.view', $photo) }}" alt="Fotografía de {{ $asset->name }}" loading="lazy"></a>
                            <div class="flex gap-1 p-2">
                                @if($photo->is_cover || ($loop->first && ! $asset->photos->contains('is_cover', true)))
                                    <span class="flex-1 rounded-lg bg-[#e8f0e9] px-2 py-2.5 text-center text-sm font-bold text-[#244f42]">★ Principal</span>
                                @else
                                    <form method="POST" action="{{ route('photos.cover', $photo) }}" class="flex-1">@csrf<button class="w-full rounded-lg bg-white px-2 py-2.5 text-sm font-bold ring-1 ring-[#e5e7df] hover:bg-[#f4f6f0]" type="submit">Poner de portada</button></form>
                                @endif
                                <form method="POST" action="{{ route('photos.delete', $photo) }}" onsubmit="return confirm('La foto se borra para siempre y no se puede recuperar. ¿Continuar?')">@csrf @method('DELETE')<button class="rounded-lg bg-white px-3 py-2.5 text-sm font-bold text-red-700 ring-1 ring-[#e5e7df] hover:bg-[#fff3ef]" type="submit" aria-label="Borrar fotografía">🗑️</button></form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('photos.store', $asset) }}" enctype="multipart/form-data" class="mt-4" data-auto-upload>
                @csrf
                <label class="file-drop !min-h-28">
                    <input id="photo-input" type="file" name="photos[]" multiple accept="image/*" required data-auto-upload-input>
                    <span class="drop-emoji" aria-hidden="true">📷</span>
                    <span class="drop-title">Añadir fotos</span>
                    <span class="text-sm muted">Se guardan solas en cuanto las eliges.</span>
                </label>
                <p class="mt-2 text-center font-semibold text-[#285c3c]" data-upload-status hidden>Subiendo fotos… no cierres esta página.</p>
                <noscript><button class="soft-button mt-3 w-full" type="submit">Guardar fotografías</button></noscript>
            </form>
        </section>

        {{-- Fechas de este bien --}}
        <section aria-label="Fechas de este bien">
            <h2 class="section-title">🔔 Fechas</h2>
            <div class="paper-card mt-4 divide-y divide-[#edf0ea]">
                @foreach($asset->reminders as $reminder)
                    <div class="flex items-center gap-3 p-4 {{ $reminder->completed ? 'opacity-60' : '' }}">
                        <div class="min-w-0 flex-1">
                            <strong class="block {{ $reminder->completed ? 'line-through' : '' }}">{{ $reminder->title }}</strong>
                            <span class="text-sm muted">{{ $reminder->due_date->format('d/m/Y') }}</span>
                            @unless($reminder->completed)<span class="badge ml-1 {{ $reminder->isUrgent() ? 'is-warn' : '' }}">{{ $reminder->whenLabel() }}</span>@endunless
                        </div>
                        <form method="POST" action="{{ route('reminders.toggle', $reminder) }}">@csrf<button class="soft-button !min-h-11 text-sm" type="submit">{{ $reminder->completed ? 'Reabrir' : '✓ Hecho' }}</button></form>
                    </div>
                @endforeach
                <form method="POST" action="{{ route('reminders.store') }}" class="space-y-3 p-4">
                    @csrf
                    <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                    <p class="font-bold">＋ Apuntar una fecha</p>
                    <label class="block"><span class="sr-only">Qué hay que recordar</span><input class="field" name="title" placeholder="Ej.: Pasar la ITV, renovar el seguro…" required></label>
                    <div class="flex gap-2">
                        <label class="block flex-1"><span class="sr-only">Fecha</span><input class="field" type="date" name="due_date" required></label>
                        <button class="primary-button" type="submit">Guardar</button>
                    </div>
                </form>
            </div>
        </section>
    </aside>
</div>

<section class="mt-12 rounded-2xl border border-[#e5e7df] bg-[#f4f6f0] p-5" aria-label="Más acciones">
    <h2 class="font-bold">Más acciones</h2>
    <div class="mt-3 flex flex-wrap gap-3">
        <a class="quiet-button bg-white ring-1 ring-[#e5e7df]" href="{{ route('assets.export', $asset) }}">⬇️ Descargar todo en un archivo ZIP</a>
        @unless($asset->archived_at)
            <form method="POST" action="{{ route('assets.archive', $asset) }}" onsubmit="return confirm('Se guarda todo, pero deja de salir en Mis bienes. Lo puedes recuperar cuando quieras. ¿Archivar?')">@csrf<button class="quiet-button bg-white ring-1 ring-[#e5e7df]" type="submit">🗄️ Archivar (ya no lo usamos)</button></form>
        @endunless
        <form method="POST" action="{{ route('assets.trash', $asset) }}" onsubmit="return confirm('Se envía a la papelera y se puede recuperar desde allí. ¿Continuar?')">@csrf @method('DELETE')<button class="quiet-button danger-button ring-1 ring-[#e9c4b9]" type="submit">🗑️ Enviar a la papelera</button></form>
    </div>
</section>
@endsection
