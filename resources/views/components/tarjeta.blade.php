@props(['producto', 'detalles' => false])
<article {{ $attributes->class('tarjeta') }}>
    <div class="tarjeta-imagen">
        <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" loading="lazy" width="600" height="{{ $producto->plantilla === 'moda' ? 800 : 600 }}">
        @if ($producto->stock === 0)
            <span class="etiqueta etiqueta-agotado">Agotado</span>
        @elseif ($producto->descuento())
            <span class="etiqueta">-{{ $producto->descuento() }} %</span>
        @endif
    </div>
    <div class="tarjeta-texto">
        <p class="tarjeta-categoria">{{ $producto->categoria }}</p>
        <h3><a class="stretched-link" href="{{ $producto->url() }}">{{ $producto->nombre }}</a></h3>
        @if ($detalles)
            <ul class="tarjeta-detalles">
                @foreach ($producto->detalles as $dato => $valor)
                    <li><span>{{ $dato }}</span> {{ $valor }}</li>
                @endforeach
            </ul>
        @endif
        <p class="precio">
            <strong>@precio($producto->precio)</strong>
            @if ($producto->descuento())
                <span class="visually-hidden">Antes:</span> <s>@precio($producto->precio_antes)</s>
            @endif
        </p>
        @if ($producto->stock > 0 && ! $producto->valores)
            <button class="btn btn-tarjeta" type="button" @click="$store.carrito.agregar({{ Js::from($producto->paraAlpine()) }})">Añadir al carrito</button>
        @elseif ($producto->stock > 0)
            <a class="btn btn-tarjeta" href="{{ $producto->url() }}" aria-label="Elegir {{ mb_strtolower($producto->opcion) }} de {{ $producto->nombre }}">Elegir {{ mb_strtolower($producto->opcion) }}</a>
        @else
            <a class="btn btn-tarjeta" href="{{ $producto->url() }}">Ver producto</a>
        @endif
    </div>
</article>
