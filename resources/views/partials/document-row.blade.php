{{-- Fila de un documento. Tocar el título lo abre; los botones están siempre a la vista.
    Uso: @include('partials.document-row', ['document' => $document, 'showAsset' => true]). Para enviarlo a la papelera: «Cambiar». --}}
@php
    $isImage = str_starts_with((string) $document->mime_type, 'image/');
    $isPdf = $document->mime_type === 'application/pdf';
    $emoji = $document->is_important ? '⭐' : ($isPdf ? '📕' : ($isImage ? '🖼️' : '📄'));
    $expired = $document->expires_at && $document->expires_at->isPast();
@endphp
<div class="list-row">
    <span class="grid h-12 w-12 flex-none place-items-center rounded-xl text-2xl {{ $document->is_important ? 'bg-[#fff0d9]' : 'bg-[#eef3ed]' }}" aria-hidden="true">{{ $emoji }}</span>
    <div class="min-w-0 flex-1">
        <a class="block truncate text-lg font-bold hover:text-[#2f6655]" href="{{ route('documents.view', $document) }}" target="_blank" rel="noopener">{{ $document->title }}</a>
        <div class="mt-1 flex flex-wrap items-center gap-1.5 text-sm">
            <span class="badge">{{ $document->type }}</span>
            @if($showAsset ?? false)
                @if($document->asset)
                    <span class="muted">de <strong>{{ $document->asset->name }}</strong></span>
                @else
                    <span class="badge is-warn">Sin bien asignado</span>
                @endif
            @endif
            @if($document->expires_at)
                <span class="badge {{ $expired ? 'is-danger' : '' }}">{{ $expired ? 'Caducó' : 'Caduca' }} el {{ $document->expires_at->format('d/m/Y') }}</span>
            @endif
        </div>
    </div>
    <div class="list-row-actions">
        <a class="soft-button" href="{{ route('documents.view', $document) }}" target="_blank" rel="noopener">👁️ Ver</a>
        <a class="quiet-button ring-1 ring-[#e5e7df]" href="{{ route('documents.download', $document) }}" aria-label="Descargar {{ $document->title }}">⬇️ Descargar</a>
        <a class="quiet-button ring-1 ring-[#e5e7df]" href="{{ route('documents.edit', $document) }}" aria-label="Cambiar datos de {{ $document->title }}">✏️ Cambiar</a>
    </div>
</div>
