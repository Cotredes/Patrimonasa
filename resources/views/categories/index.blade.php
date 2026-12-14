@extends('layouts.app', ['title' => 'Categorías'])

@section('content')
@include('partials.back', ['fallback' => route('home'), 'label' => 'Volver al inicio'])

<h1 class="text-3xl font-bold sm:text-4xl">🗂️ Categorías</h1>
<p class="mt-2 max-w-2xl text-lg muted">Los tipos de bien que salen al añadir uno. Archivar una categoría nunca borra sus bienes.</p>

<div class="mt-7 grid gap-6 lg:grid-cols-[.9fr_1.1fr]">
    <form method="POST" action="{{ route('categories.store') }}" class="paper-card h-fit space-y-5 p-5 sm:p-7">
        @csrf
        <h2 class="text-xl font-bold">＋ Crear una categoría</h2>
        <label class="block"><span class="label">Nombre</span><input class="field" name="name" value="{{ old('name') }}" placeholder="Ej.: Herramientas del taller" required></label>
        <fieldset>
            <legend class="label">Elige un dibujo</legend>
            <div class="mt-1 grid grid-cols-4 gap-2 sm:grid-cols-6">
                @foreach(\App\Models\Category::ICONS as $key => [$emoji, $label])
                    <label class="cursor-pointer" title="{{ $label }}">
                        <input class="peer sr-only" type="radio" name="icon" value="{{ $key }}" @checked(old('icon', 'archive') === $key)>
                        <span class="grid h-14 place-items-center rounded-xl border-2 border-[#dbe4db] text-2xl peer-checked:border-[#2f6655] peer-checked:bg-[#e8f0e9] peer-focus-visible:outline peer-focus-visible:outline-3 peer-focus-visible:outline-[#d39255]"><span aria-hidden="true">{{ $emoji }}</span><span class="sr-only">{{ $label }}</span></span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        <button class="primary-button w-full" type="submit">✓ Crear categoría</button>
    </form>

    <div class="space-y-3">
        @foreach($categories as $category)
            <article class="paper-card p-4 {{ $category->is_archived ? 'opacity-70' : '' }}">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="grid h-12 w-12 flex-none place-items-center rounded-xl bg-[#eef3ed] text-2xl" aria-hidden="true">{{ $category->emoji }}</span>
                    <div class="min-w-0 flex-1">
                        <strong class="block truncate text-lg">{{ $category->name }}</strong>
                        <p class="text-sm muted">{{ $category->assets_count }} {{ $category->assets_count === 1 ? 'bien' : 'bienes' }}@if($category->is_archived) · <strong>Archivada</strong>@endif</p>
                    </div>
                    @if($category->is_archived)
                        <form method="POST" action="{{ route('categories.restore', $category) }}">@csrf<button class="soft-button" type="submit">↩️ Reactivar</button></form>
                    @endif
                </div>
                @unless($category->is_archived)
                    <details class="mt-3">
                        <summary class="cursor-pointer text-sm font-bold text-[#426056]">✏️ Cambiar nombre o dibujo</summary>
                        <form method="POST" action="{{ route('categories.update', $category) }}" class="mt-3 space-y-3">
                            @csrf @method('PUT')
                            <label class="block"><span class="sr-only">Nombre de la categoría</span><input class="field" name="name" value="{{ $category->name }}" required></label>
                            <div class="flex flex-wrap gap-2">
                                @foreach(\App\Models\Category::ICONS as $key => [$emoji, $label])
                                    <label class="cursor-pointer" title="{{ $label }}">
                                        <input class="peer sr-only" type="radio" name="icon" value="{{ $key }}" @checked($category->icon === $key)>
                                        <span class="grid h-11 w-11 place-items-center rounded-lg border-2 border-[#dbe4db] text-xl peer-checked:border-[#2f6655] peer-checked:bg-[#e8f0e9]"><span aria-hidden="true">{{ $emoji }}</span><span class="sr-only">{{ $label }}</span></span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button class="soft-button" type="submit">✓ Guardar</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('categories.archive', $category) }}" class="mt-3" onsubmit="return confirm('La categoría deja de salir al añadir bienes. Sus bienes no se tocan. ¿Archivar?')">@csrf<button class="quiet-button danger-button" type="submit">🗄️ Archivar categoría</button></form>
                    </details>
                @endunless
            </article>
        @endforeach
    </div>
</div>
@endsection
