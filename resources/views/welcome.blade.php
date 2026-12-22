<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Plantilla ecommerce Bootstrap 5 y Alpine.js: moda, tecnología y hogar</title>
    <meta name="description" content="Tres plantillas ecommerce con Bootstrap 5, Alpine.js y Laravel: portada, catálogo con filtros, ficha de producto, carrito y checkout.">
    <link rel="canonical" href="{{ route('plantillas') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tienda.css') }}">
</head>
<body>
    <main class="container-xxl seccion">
        <h1 class="mb-3">Elige una plantilla para tu tienda</h1>
        <p class="lead mb-5">Las tres incluyen catálogo con filtros, ficha de producto, carrito y checkout.</p>
        <div class="row g-4">
            @foreach ($plantillas as $clave => $datos)
                <div class="col-md-4">
                    <a class="selector" href="{{ route('tienda.inicio', $clave) }}">
                        <img src="{{ asset("img/vista-{$clave}.jpg") }}" alt="Portada de la plantilla {{ $datos['nombre'] }}" width="1280" height="900">
                        <h2>{{ $datos['nombre'] }}</h2>
                        <p>{{ $datos['rubro'] }}. {{ $datos['resumen'] }}</p>
                    </a>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>
