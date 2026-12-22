@props(['titulo', 'descripcion' => null, 'imagen' => null, 'indexar' => true])
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $titulo }} | {{ $tienda['nombre'] }}</title>
    <meta name="description" content="{{ $descripcion ?? $tienda['descripcion'] }}">
    @if ($indexar)
        <link rel="canonical" href="{{ url()->current() }}">
    @else
        <meta name="robots" content="noindex">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $tienda['nombre'] }}">
    <meta property="og:title" content="{{ $titulo }}">
    <meta property="og:description" content="{{ $descripcion ?? $tienda['descripcion'] }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($imagen)
        <meta property="og:image" content="{{ asset($imagen) }}">
    @endif
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tienda.css') }}">
    <link rel="stylesheet" href="{{ asset("css/{$plantilla}.css") }}">
    <script>
        window.TIENDA = {{ Js::from([
            'plantilla' => $plantilla,
            'moneda' => config('plantillas.moneda'),
            'envio' => config('plantillas.envio'),
            'envioGratis' => config('plantillas.envio_gratis'),
        ]) }};
    </script>
    <script defer src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script defer src="{{ asset('vendor/alpine/persist.min.js') }}"></script>
    <script defer src="{{ asset('js/tienda.js') }}"></script>
    <script defer src="{{ asset('vendor/alpine/alpine.min.js') }}"></script>
    {{ $head ?? '' }}
</head>
<body class="tienda-{{ $plantilla }}" x-data>
    <a class="visually-hidden-focusable" href="#contenido">Ir al contenido</a>

    @include('partials.cabecera')

    <main id="contenido">{{ $slot }}</main>

    @include('partials.pie')
    @include('partials.carrito')
</body>
</html>
