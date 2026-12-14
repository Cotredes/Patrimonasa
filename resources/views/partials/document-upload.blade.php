{{-- Formulario para guardar papeles en 3 pasos: elegir archivo, decir qué es y guardar.
    Uso desde la ficha:   @include('partials.document-upload', ['action' => route('documents.store', $asset)])
    Uso general:          @include('partials.document-upload', ['action' => route('documents.store.general'), 'assets' => $assets, 'selectedAsset' => $id]) --}}
@php
    $types = ['Escritura' => '🏛️', 'Seguro' => '🛡️', 'ITV' => '🚗', 'Recibo' => '🧾', 'Factura' => '💶', 'Contrato' => '✍️', 'Certificado' => '📜', 'Plano' => '📐', 'Manual' => '📘', 'Otro documento' => '📄'];
    $chosenType = old('type', 'Otro documento');
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6" data-upload-form>
    @csrf

    @isset($assets)
        <label class="block">
            <span class="label text-lg">¿De qué bien es?</span>
            <select class="field text-lg" name="asset_id">
                <option value="">Todavía no lo sé (lo ordeno después)</option>
                @foreach($assets as $option)
                    <option value="{{ $option->id }}" @selected((int) old('asset_id', $selectedAsset ?? 0) === $option->id)>{{ $option->category?->emoji }} {{ $option->name }}</option>
                @endforeach
            </select>
        </label>
    @endisset

    <div>
        <span class="label text-lg">1. Elige el archivo</span>
        <label class="file-drop" data-drop>
            <input type="file" name="files[]" multiple accept=".pdf,.jpg,.jpeg,.png,.webp,.heic,.doc,.docx,.xls,.xlsx,.txt,image/*" required data-file-input>
            <span class="drop-emoji" aria-hidden="true">📎</span>
            <span class="drop-title">Toca aquí para elegir</span>
            <span class="text-sm muted">PDF, fotos del móvil, Word o Excel. Puedes elegir varios a la vez.</span>
        </label>
        <p class="file-list" data-file-list hidden></p>
    </div>

    <fieldset>
        <legend class="label text-lg">2. ¿Qué es?</legend>
        <div class="mt-1 flex flex-wrap gap-2">
            @foreach($types as $type => $emoji)
                <label class="pick"><input type="radio" name="type" value="{{ $type }}" @checked($chosenType === $type)><span><span aria-hidden="true">{{ $emoji }}</span> {{ $type === 'Otro documento' ? 'Otro' : $type }}</span></label>
            @endforeach
        </div>
    </fieldset>

    <details class="rounded-xl bg-[#f4f6f0] p-3">
        <summary class="cursor-pointer rounded-lg p-1 font-bold">Más opciones (no hace falta)</summary>
        <div class="mt-4 space-y-4">
            <label class="block"><span class="label">Ponerle un nombre</span><input class="field" name="title" value="{{ old('title') }}" placeholder="Si lo dejas vacío, se usa el nombre del archivo"></label>
            <label class="flex items-center gap-3"><input class="h-6 w-6 accent-[#2f6655]" type="checkbox" name="is_important" value="1" @checked(old('is_important'))><span class="font-semibold">⭐ Es un papel importante (sale el primero)</span></label>
        </div>
    </details>

    <button class="primary-button w-full text-lg" type="submit" data-upload-button>3. Guardar</button>
    <p class="text-center text-sm font-semibold text-[#285c3c]" data-upload-status hidden>Guardando… no cierres esta página.</p>
</form>
