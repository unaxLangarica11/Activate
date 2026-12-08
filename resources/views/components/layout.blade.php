{{-- Plantilla común de todas las páginas. Se usa así: <x-layout title="...">contenido</x-layout> --}}
@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ? $title . ' · ' : '' }}{{ config('app.name') }}</title>

    {{-- Pico.css desde CDN y después nuestra hoja propia (public/css/app.css) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="container">
        @include('partials.nav')
    </header>

    <main class="container">
        @include('partials.flash')

        {{-- Aquí va el contenido de cada página --}}
        {{ $slot }}
    </main>

    <footer class="container">
        <small>&copy; {{ date('Y') }} {{ config('app.name') }}</small>
    </footer>
</body>
</html>
