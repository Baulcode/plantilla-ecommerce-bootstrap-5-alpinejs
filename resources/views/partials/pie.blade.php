<footer class="pie">
    <div class="container-xxl">
        <div class="row gy-4">
            <div class="col-md-6">
                <p class="marca mb-2">{{ $tienda['nombre'] }}</p>
                <p class="mb-0">{{ $tienda['descripcion'] }}</p>
            </div>
            <div class="col-6 col-md-3">
                <h2>Tienda</h2>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('tienda.catalogo', $plantilla) }}">Todos los productos</a></li>
                    <li><a href="{{ route('tienda.catalogo', [$plantilla, 'ofertas' => 1]) }}">Ofertas</a></li>
                    <li><a href="{{ route('tienda.checkout', $plantilla) }}">Finalizar compra</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h2>Plantillas</h2>
                <ul class="list-unstyled mb-0">
                    @foreach (config('plantillas.disponibles') as $clave => $datos)
                        <li><a href="{{ route('tienda.inicio', $clave) }}">{{ $datos['nombre'] }}, {{ mb_strtolower($datos['rubro']) }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</footer>
