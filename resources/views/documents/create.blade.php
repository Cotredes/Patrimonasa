@extends('layouts.app', ['title' => 'Guardar un papel'])

@section('content')
<div class="mx-auto max-w-2xl">
    @include('partials.back', ['fallback' => route('documents.all'), 'label' => 'Volver a Documentos'])

    <h1 class="text-3xl font-bold sm:text-4xl">📄 Guardar un papel</h1>
    <p class="mt-2 text-lg muted">Escrituras, seguros, recibos… También vale una foto del papel hecha con el móvil.</p>

    <div class="paper-card mt-6 p-5 sm:p-8">
        @include('partials.document-upload', ['action' => route('documents.store.general'), 'assets' => $assets, 'selectedAsset' => $selectedAsset])
    </div>
</div>
@endsection
