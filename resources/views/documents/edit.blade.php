@extends('layouts.app', ['title' => 'Cambiar documento'])

@section('content')
<div class="mx-auto max-w-2xl">
    @include('partials.back', ['fallback' => $document->asset ? route('assets.show', $document->asset) : route('documents.all'), 'label' => $document->asset ? 'Volver a ' . $document->asset->name : 'Volver a Documentos'])

    <h1 class="text-3xl font-bold sm:text-4xl">✏️ {{ $document->title }}</h1>
    <p class="mt-2 text-lg muted">Cambia lo que quieras. El archivo no se toca.</p>
    <div class="mt-4 flex flex-wrap gap-2">
        <a class="soft-button" href="{{ route('documents.view', $document) }}" target="_blank" rel="noopener">👁️ Ver el archivo</a>
        <a class="quiet-button ring-1 ring-[#e5e7df]" href="{{ route('documents.download', $document) }}">⬇️ Descargar</a>
    </div>

    <form method="POST" action="{{ route('documents.update', $document) }}" class="paper-card mt-6 space-y-5 p-5 sm:p-8">
        @csrf @method('PUT')
        <label class="block"><span class="label">Nombre</span><input class="field" name="title" value="{{ old('title', $document->title) }}" required></label>
        <label class="block"><span class="label">¿De qué bien es?</span>
            <select class="field" name="asset_id">
                <option value="">Todavía no lo sé</option>
                @foreach($assets as $asset)
                    <option value="{{ $asset->id }}" @selected(old('asset_id', $document->asset_id) == $asset->id)>{{ $asset->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="block"><span class="label">¿Qué es?</span>
            <input class="field" name="type" list="document-types" value="{{ old('type', $document->type) }}" required>
            <datalist id="document-types">@foreach(['Escritura', 'Seguro', 'ITV', 'Recibo', 'Factura', 'Contrato', 'Certificado', 'Plano', 'Manual', 'Otro documento'] as $t)<option>{{ $t }}</option>@endforeach</datalist>
        </label>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block"><span class="label">Fecha del papel</span><input class="field" type="date" name="document_date" value="{{ old('document_date', optional($document->document_date)->format('Y-m-d')) }}"></label>
            <label class="block"><span class="label">¿Caduca? ¿Cuándo?</span><input class="field" type="date" name="expires_at" value="{{ old('expires_at', optional($document->expires_at)->format('Y-m-d')) }}"><small class="mt-1 block muted">Por ejemplo, un seguro o la ITV.</small></label>
        </div>
        <label class="block"><span class="label">Notas</span><textarea class="field min-h-28" name="notes" placeholder="Ej.: el original está en la carpeta azul">{{ old('notes', $document->notes) }}</textarea></label>
        <label class="flex items-center gap-3"><input class="h-6 w-6 accent-[#2f6655]" type="checkbox" name="is_important" value="1" @checked(old('is_important', $document->is_important))><span class="font-semibold">⭐ Es un papel importante</span></label>
        <div class="flex gap-3 mobile-stack">
            <a class="soft-button flex-1" href="{{ $document->asset ? route('assets.show', $document->asset) : route('documents.all') }}">Cancelar</a>
            <button class="primary-button flex-1" type="submit">Guardar cambios</button>
        </div>
    </form>

    <form method="POST" action="{{ route('documents.trash', $document) }}" class="mt-8 border-t border-[#e5e7df] pt-5">
        @csrf @method('DELETE')
        <p class="text-sm muted">¿Ya no lo necesitas? Va a la papelera y se puede recuperar.</p>
        <button class="quiet-button danger-button mt-2 ring-1 ring-[#e9c4b9]" type="submit">🗑️ Enviar a la papelera</button>
    </form>
</div>
@endsection
