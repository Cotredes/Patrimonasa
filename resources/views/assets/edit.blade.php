@extends('layouts.app', ['title' => 'Editar ' . $asset->name])

@php
    // Qué campos tienen sentido para cada tipo de bien (según el dibujo de su categoría).
    // Si un campo ya tiene algo escrito, se enseña siempre, sea del tipo que sea.
    $place = 'home building key map';
    $vehicle = 'car tractor boat';
    $thing = 'tools jewel art furniture archive';
    $v = fn (string $key) => old($key, $asset->details[$key] ?? '');
    $field = fn (string $key, string $label, string $for, array $attrs = []) => compact('key', 'label', 'for', 'attrs');
    $groups = [
        '📍 Dónde está' => [
            $field('address', 'Dirección', $place),
            $field('town', 'Localidad', $place),
            $field('province', 'Provincia', $place),
            $field('postal_code', 'Código postal', 'home building key'),
            $field('location', 'Dónde está guardado o aparcado', "$vehicle $thing", ['placeholder' => 'Ej.: en el garaje de la calle Mayor']),
        ],
        '🚗 Del vehículo' => [
            $field('brand', 'Marca', "$vehicle $thing"),
            $field('model', 'Modelo', "$vehicle $thing"),
            $field('registration', 'Matrícula', $vehicle),
            $field('vin', 'Número de bastidor o de serie', "$vehicle tools"),
            $field('year', 'Año', "$vehicle $thing", ['type' => 'number', 'min' => 1900, 'max' => 2100, 'inputmode' => 'numeric']),
            $field('color', 'Color', $vehicle),
        ],
        '📐 Del inmueble o terreno' => [
            $field('cadastral_reference', 'Referencia catastral', $place),
            $field('plot', 'Polígono y parcela', 'map'),
            $field('land_use', 'Uso del terreno', 'map', ['placeholder' => 'Ej.: olivar, secano, urbano…']),
            $field('surface', 'Superficie', $place, ['placeholder' => 'Ej.: 120 m²']),
        ],
        '👤 Otros datos' => [
            $field('holder', 'A nombre de quién está', 'all'),
            $field('acquired_at', 'Cuándo se compró o heredó', 'all', ['type' => 'date']),
        ],
    ];
@endphp

@section('content')
<div class="mx-auto max-w-3xl">
    @include('partials.back', ['fallback' => route('assets.show', $asset), 'label' => 'Volver a ' . $asset->name])

    <h1 class="text-3xl font-bold sm:text-4xl">✏️ {{ $asset->name }}</h1>
    <p class="mt-2 text-lg muted">Rellena solo lo que sepas. Todo se puede cambiar más tarde.</p>

    <form method="POST" action="{{ route('assets.update', $asset) }}" class="paper-card mt-6 space-y-7 p-5 sm:p-8" data-asset-form>
        @csrf @method('PUT')

        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block"><span class="label">Nombre</span><input class="field" name="name" value="{{ old('name', $asset->name) }}" required></label>
            <label class="block"><span class="label">Tipo de bien</span>
                <select class="field" name="category_id" required data-category-select>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" data-icon="{{ $category->icon }}" @selected(old('category_id', $asset->category_id) == $category->id)>{{ $category->emoji }} {{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <label class="block"><span class="label">Descripción corta</span><textarea class="field min-h-24" name="description" placeholder="Qué es, en una o dos frases">{{ old('description', $asset->description) }}</textarea></label>

        @foreach($groups as $title => $fields)
            <fieldset class="border-t border-[#edf0ea] pt-6" data-field-group>
                <legend class="text-xl font-bold">{{ $title }}</legend>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    @foreach($fields as $f)
                        <label class="block" data-for="{{ $f['for'] }}">
                            <span class="label">{{ $f['label'] }}</span>
                            <input class="field" name="{{ $f['key'] }}" value="{{ $v($f['key']) }}"
                                @foreach($f['attrs'] as $attr => $val) {{ $attr }}="{{ $val }}" @endforeach>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach

        <fieldset class="border-t border-[#edf0ea] pt-6">
            <legend class="text-xl font-bold">🗺️ Ubicación en Google Maps</legend>
            <label class="mt-4 block"><span class="sr-only">Enlace de Google Maps</span><input class="field" type="url" name="map_url" inputmode="url" placeholder="https://maps.app.goo.gl/…" value="{{ $v('map_url') }}"></label>
            <small class="mt-2 block muted">En Google Maps busca el sitio, pulsa <strong>Compartir</strong>, luego <strong>Copiar enlace</strong>, y pégalo aquí. Así aparecerá el botón «Ver en Google Maps».</small>
        </fieldset>

        <label class="block border-t border-[#edf0ea] pt-6"><span class="label text-xl">📝 Notas</span><textarea class="field min-h-32" name="notes" placeholder="Ej.: Las escrituras originales están en la carpeta azul del despacho.">{{ old('notes', $asset->notes) }}</textarea></label>

        <button class="quiet-button !px-0 underline" type="button" data-show-all-fields hidden>Ver todos los campos</button>

        <div class="flex gap-3 mobile-stack">
            <a class="soft-button flex-1" href="{{ route('assets.show', $asset) }}">Cancelar</a>
            <button class="primary-button flex-1 text-lg" type="submit">✓ Guardar</button>
        </div>
    </form>
</div>

<script>
    // Enseña solo los campos que tocan al tipo de bien elegido. Sin JavaScript se ven todos.
    (() => {
        const form = document.querySelector('[data-asset-form]');
        const select = form.querySelector('[data-category-select]');
        const showAll = form.querySelector('[data-show-all-fields]');
        let everything = false;
        const refresh = () => {
            const icon = select.selectedOptions[0]?.dataset.icon || 'archive';
            form.querySelectorAll('[data-for]').forEach((el) => {
                const kinds = el.dataset.for.split(' ');
                const hasValue = el.querySelector('input')?.value.trim() !== '';
                el.hidden = !(everything || hasValue || kinds.includes('all') || kinds.includes(icon));
            });
            form.querySelectorAll('[data-field-group]').forEach((group) => {
                group.hidden = !group.querySelector('[data-for]:not([hidden])');
            });
            showAll.hidden = everything;
        };
        select.addEventListener('change', refresh);
        showAll.addEventListener('click', () => { everything = true; refresh(); });
        refresh();
    })();
</script>
@endsection
