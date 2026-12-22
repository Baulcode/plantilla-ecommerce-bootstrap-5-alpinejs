<x-tienda-layout titulo="Ropa de lino, lana y algodón" :imagen="$destacados[0]->imagen">
    <section class="portada-moda">
        <div class="portada-moda-texto">
            <h1>Menos prendas, <em>mejor</em> hechas</h1>
            <p>Lana, lino y algodón en cortes que no pasan de moda.</p>
            <a class="btn btn-principal" href="{{ route('tienda.catalogo', $plantilla) }}">Ver la colección</a>
        </div>
        @foreach ($destacados->take(2) as $producto)
            <a class="portada-moda-imagen" href="{{ $producto->url() }}">
                <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" width="600" height="800">
                <span>{{ $producto->nombre }}</span>
            </a>
        @endforeach
    </section>

    <section class="container-xxl seccion">
        <div class="encabezado">
            <h2 class="titulo-seccion">Para esta temporada</h2>
            <a href="{{ route('tienda.catalogo', $plantilla) }}">Ver todo</a>
        </div>
        <div class="rejilla">
            @foreach ($productos->slice(2, 4) as $producto)
                <x-tarjeta :producto="$producto" />
            @endforeach
        </div>
    </section>

    <section class="indice-moda">
        <div class="container-xxl">
            <h2 class="visually-hidden">Categorías</h2>
            <ul>
                @foreach ($categorias as $categoria => $cantidad)
                    <li><a href="{{ route('tienda.catalogo', [$plantilla, 'categoria' => $categoria]) }}">{{ $categoria }}</a></li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="container-xxl seccion">
        <h2 class="titulo-seccion">Rebajas</h2>
        <div class="rebajas-moda">
            @foreach ($ofertas as $producto)
                <x-tarjeta :producto="$producto" />
            @endforeach
        </div>
    </section>
</x-tienda-layout>
