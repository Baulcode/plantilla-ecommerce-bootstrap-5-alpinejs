<x-tienda-layout :titulo="$producto->nombre" :descripcion="$producto->nombre.': '.$producto->resumen.' Cómpralo online en '.$tienda['nombre'].'.'" :imagen="$producto->imagen">
    <x-slot:head>
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => $producto->nombre,
                'description' => $producto->resumen,
                'image' => asset($producto->imagen),
                'category' => $producto->categoria,
                'offers' => [
                    '@type' => 'Offer',
                    'url' => $producto->url(),
                    'price' => $producto->precio,
                    'priceCurrency' => 'PEN',
                    'availability' => 'https://schema.org/'.($producto->stock > 0 ? 'InStock' : 'OutOfStock'),
                ],
            ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
        </script>
    </x-slot:head>

    <div class="container-xxl seccion">
        <nav aria-label="Ruta de navegación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('tienda.inicio', $plantilla) }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('tienda.catalogo', [$plantilla, 'categoria' => $producto->categoria]) }}">{{ $producto->categoria }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $producto->nombre }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5">
            <div class="col-md-6">
                <img class="ficha-imagen" src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" width="600" height="{{ $plantilla === 'moda' ? 800 : 600 }}">
            </div>
            <div class="col-md-6" x-data="ficha({{ Js::from($producto->paraAlpine()) }}, {{ Js::from($producto->valores) }})">
                <h1>{{ $producto->nombre }}</h1>
                <p class="precio precio-grande">
                    <strong>@precio($producto->precio)</strong>
                    @if ($producto->descuento())
                        <span class="visually-hidden">Antes:</span> <s>@precio($producto->precio_antes)</s>
                        <span class="etiqueta">-{{ $producto->descuento() }} %</span>
                    @endif
                </p>
                <p class="ficha-descripcion">{{ $producto->descripcion }}</p>

                @if ($producto->stock > 0)
                    @if ($producto->valores)
                        <fieldset class="opciones mb-4">
                            <legend>{{ $producto->opcion }}</legend>
                            @foreach ($producto->valores as $valor)
                                <input class="btn-check" type="radio" name="valor" id="valor-{{ $loop->index }}" value="{{ $valor }}" x-model="valor" @change="faltaValor = false">
                                <label class="btn" for="valor-{{ $loop->index }}">{{ $valor }}</label>
                            @endforeach
                            <p class="error" role="alert" x-show="faltaValor" x-cloak>Elige una opción de {{ mb_strtolower($producto->opcion) }} para continuar.</p>
                        </fieldset>
                    @endif
                    <div class="d-flex gap-3 mb-3">
                        <div class="cantidad cantidad-grande">
                            <button type="button" @click="cantidad--" :disabled="cantidad <= 1" aria-label="Quitar una unidad">−</button>
                            <span x-text="cantidad" aria-live="polite">1</span>
                            <button type="button" @click="cantidad++" :disabled="cantidad >= Math.min(producto.stock, 20)" aria-label="Añadir una unidad">+</button>
                        </div>
                        <button class="btn btn-principal flex-grow-1" type="button" @click="agregar()">Añadir al carrito</button>
                    </div>
                    <p class="small">{{ $producto->stock <= 6 ? "Quedan {$producto->stock} unidades" : 'En stock' }}</p>
                @else
                    <p class="aviso-agotado">Este producto está agotado.</p>
                @endif

                <table class="table ficha-detalles">
                    <tbody>
                        @foreach ($producto->detalles as $dato => $valor)
                            <tr><th scope="row">{{ $dato }}</th><td>{{ $valor }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <section class="mt-5 pt-4">
            <h2 class="titulo-seccion">También te puede gustar</h2>
            <div class="rejilla">
                @foreach ($relacionados as $relacionado)
                    <x-tarjeta :producto="$relacionado" />
                @endforeach
            </div>
        </section>
    </div>
</x-tienda-layout>
