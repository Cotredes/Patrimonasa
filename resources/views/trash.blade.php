@extends('layouts.app', ['title' => 'Papelera'])

@section('content')
@include('partials.back', ['fallback' => route('home'), 'label' => 'Volver al inicio'])

<h1 class="text-3xl font-bold sm:text-4xl">🗑️ Papelera</h1>
<p class="mt-2 max-w-2xl text-lg muted">Aquí no se pierde nada: pulsa <strong>Recuperar</strong> y vuelve a su sitio. Solo la persona administradora puede borrar para siempre.</p>

<div class="mt-7 grid gap-6 lg:grid-cols-2">
    <section aria-label="Bienes en la papelera">
        <h2 class="section-title">📦 Bienes <span class="text-lg font-semibold muted">({{ $assets->count() }})</span></h2>
        <div class="paper-card mt-4 divide-y divide-[#edf0ea]">
            @forelse($assets as $asset)
                <div class="list-row">
                    <span class="text-2xl" aria-hidden="true">{{ $asset->category?->emoji ?? '📦' }}</span>
                    <div class="min-w-0 flex-1">
                        <strong class="block truncate text-lg">{{ $asset->name }}</strong>
                        <p class="text-sm muted">{{ $asset->category->name ?? 'Sin categoría' }} · a la papelera el {{ $asset->deleted_at->format('d/m/Y') }}</p>
                    </div>
                    <div class="list-row-actions">
                        <form method="POST" action="{{ route('trash.asset.restore', $asset->id) }}">@csrf<button class="primary-button w-full" type="submit">↩️ Recuperar</button></form>
                        @if(auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('trash.asset.force', $asset->id) }}" onsubmit="return confirm('Esto borra el bien y sus papeles para siempre. ¿Seguro que quieres continuar?')">@csrf @method('DELETE')<button class="quiet-button danger-button w-full" type="submit">Borrar para siempre</button></form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-7 muted">No hay bienes en la papelera.</div>
            @endforelse
        </div>
    </section>

    <section aria-label="Documentos en la papelera">
        <h2 class="section-title">📄 Papeles <span class="text-lg font-semibold muted">({{ $documents->count() }})</span></h2>
        <div class="paper-card mt-4 divide-y divide-[#edf0ea]">
            @forelse($documents as $document)
                <div class="list-row">
                    <span class="text-2xl" aria-hidden="true">📄</span>
                    <div class="min-w-0 flex-1">
                        <strong class="block truncate text-lg">{{ $document->title }}</strong>
                        <p class="text-sm muted">{{ $document->asset?->name ?? 'Sin bien' }} · a la papelera el {{ $document->deleted_at->format('d/m/Y') }}</p>
                    </div>
                    <div class="list-row-actions">
                        <form method="POST" action="{{ route('trash.document.restore', $document->id) }}">@csrf<button class="primary-button w-full" type="submit">↩️ Recuperar</button></form>
                    </div>
                </div>
            @empty
                <div class="p-7 muted">No hay papeles en la papelera.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection
