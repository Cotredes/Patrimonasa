{{-- Tarjeta de un bien: toda la tarjeta se puede tocar para abrir la ficha.
    Uso: @include('partials.asset-card', ['asset' => $asset]) --}}
<a href="{{ route('assets.show', $asset) }}" class="paper-card group block overflow-hidden transition hover:-translate-y-0.5 hover:border-[#9fc4a8]">
    @if($asset->coverPhoto)
        <img class="h-40 w-full object-cover" src="{{ route('photos.view', $asset->coverPhoto) }}" alt="" loading="lazy">
    @else
        <div class="grid h-40 place-items-center bg-[#eef3ed] text-6xl" aria-hidden="true">{{ $asset->category?->emoji ?? '📦' }}</div>
    @endif
    <div class="p-4">
        <div class="flex items-start justify-between gap-2">
            <strong class="text-lg leading-snug group-hover:text-[#2f6655]">{{ $asset->name }}</strong>
            @if($asset->is_favorite)<span class="text-xl text-[#c4773e]" title="Favorito" aria-label="Favorito">★</span>@endif
        </div>
        <div class="mt-2 flex flex-wrap gap-1.5">
            <span class="badge">{{ $asset->category?->emoji }} {{ $asset->category?->name ?? 'Sin categoría' }}</span>
            @isset($asset->documents_count)
                <span class="badge">📄 {{ $asset->documents_count }} {{ $asset->documents_count === 1 ? 'papel' : 'papeles' }}</span>
            @endisset
            @if($asset->archived_at)<span class="badge is-warn">🗄️ Archivado</span>@endif
        </div>
    </div>
</a>
