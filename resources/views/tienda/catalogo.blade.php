<x-tienda-layout titulo="Productos" :descripcion="'Catálogo de '.$tienda['nombre'].'. '.$tienda['descripcion']">
    <div class="container-xxl seccion" x-data="catalogo({{ Js::from($productos->map->paraAlpine()) }}, {{ $precioMaximo }})">
        <h1>Productos</h1>
        <div class="row g-4 g-lg-5">
            <aside class="col-lg-3">
                <button class="btn btn-secundario w-100 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#filtros" aria-expanded="false" aria-controls="filtros">
                    <i class="bi bi-sliders" aria-hidden="true"></i> Filtros
                </button>
                <div class="collapse d-lg-block filtros" id="filtros">
                    <div class="mb-4">
                        <label class="form-label" for="filtro-busqueda">Buscar</label>
                        <input class="form-control" id="filtro-busqueda" type="search" x-model.debounce.200ms="busqueda">
                    </div>
                    <fieldset class="mb-4">
                        <legend>Categoría</legend>
                        @foreach ($categorias as $categoria => $cantidad)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="cat-{{ $loop->index }}" value="{{ $categoria }}" x-model="categorias">
                                <label class="form-check-label d-flex justify-content-between" for="cat-{{ $loop->index }}">{{ $categoria }} <span>{{ $cantidad }}</span></label>
                            </div>
                        @endforeach
                    </fieldset>
                    <div class="mb-4">
                        <label class="form-label" for="filtro-precio">Precio máximo: <strong x-text="$precio(precio)">@precio($precioMaximo)</strong></label>
                        <input class="form-range" id="filtro-precio" type="range" min="50" max="{{ $precioMaximo }}" x-model.number="precio">
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" role="switch" id="filtro-ofertas" x-model="soloOfertas">
                        <label class="form-check-label" for="filtro-ofertas">Solo ofertas</label>
                    </div>
                    <button class="btn btn-secundario w-100" type="button" @click="limpiar()">Limpiar filtros</button>
                </div>
            </aside>

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
                    <p class="mb-0" role="status"><span x-text="visibles.length">{{ $productos->count() }}</span> <span x-text="visibles.length === 1 ? 'producto' : 'productos'">productos</span></p>
                    <div class="d-flex align-items-center gap-2">
                        <label class="text-nowrap d-none d-sm-block" for="orden">Ordenar por</label>
                        <select class="form-select" id="orden" x-model="orden">
                            <option value="destacados">Destacados</option>
                            <option value="menor">Precio: menor a mayor</option>
                            <option value="mayor">Precio: mayor a menor</option>
                            <option value="nombre">Nombre</option>
                        </select>
                    </div>
                </div>
                <div class="rejilla rejilla-catalogo">
                    @foreach ($productos as $producto)
                        <x-tarjeta :producto="$producto" x-show="posicion({{ $producto->id }}) !== -1" ::style="{ order: posicion({{ $producto->id }}) }" />
                    @endforeach
                </div>
                <div class="text-center py-5" x-show="!visibles.length" x-cloak>
                    <p>Ningún producto coincide con estos filtros.</p>
                    <button class="btn btn-principal" type="button" @click="limpiar()">Limpiar filtros</button>
                </div>
            </div>
        </div>
    </div>
</x-tienda-layout>
