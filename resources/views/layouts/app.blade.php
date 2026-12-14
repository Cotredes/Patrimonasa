<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#2f6655"><meta name="description" content="Tu archivo familiar de bienes y documentos">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}"><title>{{ $title ?? 'Patrimonasa' }} · Patrimonasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
<a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:font-bold">Saltar al contenido</a>
@php
    // Menú principal: lo mismo arriba (ordenador) y abajo (móvil), siempre en el mismo orden.
    $nav = [
        ['route' => 'home', 'match' => 'home', 'emoji' => '🏠', 'label' => 'Inicio', 'short' => 'Inicio'],
        ['route' => 'assets.index', 'match' => 'assets.*', 'emoji' => '📦', 'label' => 'Mis bienes', 'short' => 'Bienes'],
        ['route' => 'documents.all', 'match' => 'documents.*', 'emoji' => '📄', 'label' => 'Documentos', 'short' => 'Papeles'],
        ['route' => 'reminders.index', 'match' => 'reminders.*', 'emoji' => '🔔', 'label' => 'Recordatorios', 'short' => 'Fechas'],
    ];
@endphp
<header class="sticky top-0 z-30 border-b border-[#e5e7df] bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 sm:px-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Ir al inicio">
            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-[#2f6655] text-2xl text-white" aria-hidden="true">🏡</span>
            <strong class="text-xl tracking-tight">Patrimonasa</strong>
        </a>
        @auth
            <nav class="ml-4 hidden items-center gap-1 md:flex" aria-label="Navegación principal">
                @foreach($nav as $item)
                    <a href="{{ route($item['route']) }}" class="top-link {{ request()->routeIs($item['match']) ? 'is-active' : '' }}" @if(request()->routeIs($item['match'])) aria-current="page" @endif>
                        <span class="nav-emoji" aria-hidden="true">{{ $item['emoji'] }}</span>{{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="ml-auto flex items-center gap-2">
                <a href="{{ route('add') }}" class="primary-button hidden md:inline-flex">＋ Añadir</a>
                <details class="relative" data-menu>
                    <summary class="quiet-button cursor-pointer list-none ring-1 ring-[#e5e7df] [&::-webkit-details-marker]:hidden" aria-label="Más opciones">
                        <span aria-hidden="true">☰</span> Más
                    </summary>
                    <div class="absolute right-0 mt-2 w-72 overflow-hidden rounded-2xl border border-[#e5e7df] bg-white shadow-xl">
                        <p class="border-b border-[#edf0ea] px-4 py-3 text-sm muted">Hola, <strong class="text-[#24352f]">{{ Str::before(auth()->user()->name, ' ') }}</strong></p>
                        <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-4 py-3 font-semibold hover:bg-[#f4f6f0]"><span aria-hidden="true">🗂️</span> Categorías</a>
                        <a href="{{ route('assets.index', ['archivados' => 1]) }}" class="flex items-center gap-3 px-4 py-3 font-semibold hover:bg-[#f4f6f0]"><span aria-hidden="true">🗄️</span> Bienes archivados</a>
                        <a href="{{ route('trash.index') }}" class="flex items-center gap-3 px-4 py-3 font-semibold hover:bg-[#f4f6f0]"><span aria-hidden="true">🗑️</span> Papelera</a>
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-[#edf0ea]">@csrf<button class="flex w-full items-center gap-3 px-4 py-3 text-left font-semibold text-[#9a402e] hover:bg-[#fff3ef]" type="submit"><span aria-hidden="true">🚪</span> Salir de Patrimonasa</button></form>
                    </div>
                </details>
            </div>
        @endauth
    </div>
</header>

<main id="contenido" class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-9">@include('partials.flash') @yield('content')</main>

<footer class="mx-auto max-w-7xl px-4 pb-10 pt-2 sm:px-6">
    <div class="signature-card mx-auto max-w-2xl text-center" aria-label="Patrimonasa está hecho por Ángel Muñoz">
        <span class="signature-spark" aria-hidden="true">✦</span>
        <p class="signature-text">Hecho por Ángel Muñoz con mucho cariño</p>
        <span class="signature-spark" aria-hidden="true">✦</span>
    </div>
    <p class="mt-4 text-center text-sm muted">Patrimonasa · Un lugar tranquilo para lo que importa.</p>
</footer>

@auth
<nav class="bottom-nav" aria-label="Navegación principal (móvil)">
    @foreach($nav as $i => $item)
        @if($i === 2)
            <a href="{{ route('add') }}" class="is-add {{ request()->routeIs('add') ? 'is-active' : '' }}"><span class="nav-emoji" aria-hidden="true">＋</span>Añadir</a>
        @endif
        <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['match']) ? 'is-active' : '' }}" @if(request()->routeIs($item['match'])) aria-current="page" @endif>
            <span class="nav-emoji" aria-hidden="true">{{ $item['emoji'] }}</span>{{ $item['short'] }}
        </a>
    @endforeach
</nav>
@endauth
</body></html>
