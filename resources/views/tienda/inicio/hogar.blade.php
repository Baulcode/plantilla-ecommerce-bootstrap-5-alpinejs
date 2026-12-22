<x-tienda-layout titulo="Muebles, lámparas y decoración" :imagen="$destacados[0]->imagen">
    <section class="container-xxl mosaico">
        <div class="mosaico-texto">
            <h1>Una casa que se siente tuya</h1>
            <p>Muebles y objetos de madera, barro y lino que envejecen contigo.</p>
            <a class="btn btn-acento" href="{{ route('tienda.catalogo', $plantilla) }}">Ver productos</a>
        </div>
        @foreach ($destacados as $producto)
            <a class="mosaico-pieza pieza-{{ $loop->iteration }}" href="{{ $producto->url() }}">
                <img src="{{ asset($producto->imagen) }}" alt="" width="600" height="600">
                <span>{{ $producto->nombre }} <strong>@precio($producto->precio)</strong></span>
            </a>
        @endforeach
    </section>

    <section class="container-xxl seccion">
        <h2 class="titulo-seccion">Compra por ambiente</h2>
        <ul class="ambientes">
            @foreach ($categorias as $categoria => $cantidad)
                <li>
                    <a href="{{ route('tienda.catalogo', [$plantilla, 'categoria' => $categoria]) }}">
                        <img src="{{ asset($productos->where('categoria', $categoria)->last()->imagen) }}" alt="" loading="lazy" width="600" height="600">
                        {{ $categoria }}
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="ofertas-hogar">
        <div class="container-xxl seccion">
            <div class="encabezado">
                <h2 class="titulo-seccion">Rebajado este mes</h2>
                <a href="{{ route('tienda.catalogo', [$plantilla, 'ofertas' => 1]) }}">Ver ofertas</a>
            </div>
            <div class="rejilla rejilla-3">
                @foreach ($ofertas as $producto)
                    <x-tarjeta :producto="$producto" />
                @endforeach
            </div>
        </div>
    </section>
</x-tienda-layout>
