@php
    $iconos = ['Laptops' => 'laptop', 'Celulares' => 'phone', 'Audio' => 'headphones', 'Monitores' => 'display', 'Relojes' => 'smartwatch', 'Accesorios' => 'keyboard'];
    $principal = $destacados->first();
@endphp
<x-tienda-layout titulo="Laptops, celulares y audio" :imagen="$principal->imagen">
    <div class="container-xxl portada-tec">
        <nav class="categorias-tec" aria-label="Categorías">
            <ul>
                @foreach ($categorias as $categoria => $cantidad)
                    <li><a href="{{ route('tienda.catalogo', [$plantilla, 'categoria' => $categoria]) }}"><i class="bi bi-{{ $iconos[$categoria] ?? 'box' }}" aria-hidden="true"></i> {{ $categoria }} <span>{{ $cantidad }}</span></a></li>
                @endforeach
            </ul>
        </nav>
        <section class="principal-tec">
            <div>
                <h1>{{ str_replace(' ', " ", $principal->nombre) }}: todo el día sin cargador</h1>
                <p>{{ $principal->resumen }}</p>
                <p class="precio precio-grande"><strong>@precio($principal->precio)</strong> <s>@precio($principal->precio_antes)</s></p>
                <a class="btn btn-acento" href="{{ $principal->url() }}">Ver la laptop</a>
            </div>
            <img src="{{ asset('img/tecnologia/laptop-recorte.svg') }}" alt="{{ $principal->nombre }}" width="500" height="340">
        </section>
    </div>

    <section class="container-xxl seccion pt-0">
        <div class="encabezado">
            <h2 class="titulo-seccion">Ofertas</h2>
            <a href="{{ route('tienda.catalogo', [$plantilla, 'ofertas' => 1]) }}">Ver todas las ofertas</a>
        </div>
        <div class="rejilla">
            @foreach ($ofertas as $producto)
                <x-tarjeta :producto="$producto" />
            @endforeach
        </div>
    </section>

    <section class="container-xxl seccion pt-0">
        <h2 class="titulo-seccion">Compara antes de elegir</h2>
        <div class="rejilla rejilla-3">
            @foreach ($productos->whereNull('precio_antes')->take(3) as $producto)
                <x-tarjeta :producto="$producto" detalles />
            @endforeach
        </div>
    </section>

    <section class="garantias-tec">
        <div class="container-xxl">
            <p><i class="bi bi-shield-check" aria-hidden="true"></i> Garantía de 12 meses</p>
            <p><i class="bi bi-truck" aria-hidden="true"></i> Envío a todo el país</p>
            <p><i class="bi bi-cash-coin" aria-hidden="true"></i> Pago contra entrega</p>
        </div>
    </section>
</x-tienda-layout>
