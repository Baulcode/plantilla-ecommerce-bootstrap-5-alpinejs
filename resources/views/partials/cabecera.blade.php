<p class="barra-envio">Envío gratis desde @precio(config('plantillas.envio_gratis'))</p>
<header class="cabecera sticky-top">
    <nav class="navbar navbar-expand-lg" aria-label="Principal">
        <div class="container-xxl">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir el menú">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <a class="navbar-brand marca" href="{{ route('tienda.inicio', $plantilla) }}">{{ $tienda['nombre'] }}</a>
            <button class="btn boton-carrito order-lg-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#carrito" aria-controls="carrito">
                <i class="bi bi-bag" aria-hidden="true"></i>
                <span class="visually-hidden">Abrir el carrito, productos:</span>
                <span class="contador" x-text="$store.carrito.cantidad">0</span>
            </button>
            <div class="collapse navbar-collapse order-lg-2" id="menu">
                <ul class="navbar-nav">
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('tienda.inicio')]) href="{{ route('tienda.inicio', $plantilla) }}">Inicio</a></li>
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('tienda.catalogo', 'tienda.producto')]) href="{{ route('tienda.catalogo', $plantilla) }}">Productos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('tienda.catalogo', [$plantilla, 'ofertas' => 1]) }}">Ofertas</a></li>
                </ul>
                <form class="buscador" role="search" action="{{ route('tienda.catalogo', $plantilla) }}">
                    <label class="visually-hidden" for="buscar">Buscar productos</label>
                    <input class="form-control" id="buscar" type="search" name="q" placeholder="Buscar productos">
                    <button class="btn" type="submit" aria-label="Buscar"><i class="bi bi-search" aria-hidden="true"></i></button>
                </form>
            </div>
        </div>
    </nav>
</header>
