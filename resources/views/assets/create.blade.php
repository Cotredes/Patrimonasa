@extends('layouts.app', ['title' => 'Añadir un bien'])

@section('content')
<div class="mx-auto max-w-2xl">
    @include('partials.back', ['fallback' => route('assets.index'), 'label' => 'Volver a Mis bienes'])

    <h1 class="text-3xl font-bold sm:text-4xl">🏠 Añadir un bien</h1>
    <p class="mt-2 text-lg muted">Solo dos preguntas. Las fotos, los papeles y los datos se añaden después.</p>

    <form method="POST" action="{{ route('assets.store') }}" class="paper-card mt-6 space-y-8 p-5 sm:p-8">
        @csrf
        <fieldset>
            <legend class="label text-lg">1. ¿Qué es?</legend>
            <div class="mt-2 grid grid-cols-2 gap-3">
                @foreach($categories as $category)
                    <label class="cursor-pointer">
                        <input class="peer sr-only" type="radio" name="category_id" value="{{ $category->id }}" @checked(old('category_id') == $category->id) required>
                        <span class="flex min-h-24 flex-col items-center justify-center gap-1 rounded-2xl border-2 border-[#dbe4db] p-3 text-center font-bold peer-checked:border-[#2f6655] peer-checked:bg-[#e8f0e9] peer-focus-visible:outline peer-focus-visible:outline-3 peer-focus-visible:outline-[#d39255] hover:border-[#9fc4a8]">
                            <span class="text-4xl" aria-hidden="true">{{ $category->emoji }}</span>{{ $category->name }}
                        </span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <label class="block">
            <span class="label text-lg">2. ¿Cómo lo llamáis?</span>
            <input class="field text-lg" name="name" value="{{ old('name') }}" placeholder="Por ejemplo: Casa del pueblo, Coche de mamá…" required>
            <small class="mt-2 block muted">El nombre con el que lo reconocéis en casa.</small>
        </label>

        <div class="flex gap-3 mobile-stack">
            <a class="soft-button flex-1" href="{{ route('assets.index') }}">Cancelar</a>
            <button class="primary-button flex-1 text-lg" type="submit">✓ Guardar</button>
        </div>
    </form>
</div>
@endsection
