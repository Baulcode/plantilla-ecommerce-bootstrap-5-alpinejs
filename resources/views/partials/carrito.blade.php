<aside class="offcanvas offcanvas-end panel-carrito" tabindex="-1" id="carrito" aria-labelledby="carrito-titulo">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title" id="carrito-titulo">Tu carrito</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar el carrito"></button>
    </div>
    <p class="visually-hidden" role="status" x-text="$store.carrito.aviso"></p>

    <div class="offcanvas-body">
        <div x-show="!$store.carrito.items.length" class="text-center py-5">
            <p>Todavía no has añadido productos.</p>
            <a class="btn btn-principal" href="{{ route('tienda.catalogo', $plantilla) }}">Ver productos</a>
        </div>

        <div x-show="$store.carrito.items.length" x-cloak>
            <p class="small mb-2" x-text="$store.carrito.faltaEnvioGratis > 0
                ? `Te faltan ${$precio($store.carrito.faltaEnvioGratis)} para el envío gratis`
                : 'Tienes envío gratis'"></p>
            <div class="progreso mb-4" aria-hidden="true"><span :style="`width: ${$store.carrito.progresoEnvio}%`"></span></div>

            <ul class="list-unstyled mb-0">
                <template x-for="item in $store.carrito.items" :key="item.clave">
                    <li class="linea">
                        <img :src="item.imagen" alt="" width="72" height="84">
                        <div class="flex-grow-1">
                            <a :href="item.url" x-text="item.nombre"></a>
                            <p class="small mb-2" x-show="item.valor" x-text="item.valor"></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="cantidad">
                                    <button type="button" @click="$store.carrito.cambiar(item.clave, item.cantidad - 1)" :disabled="item.cantidad <= 1" :aria-label="`Quitar una unidad de ${item.nombre}`">−</button>
                                    <span x-text="item.cantidad"></span>
                                    <button type="button" @click="$store.carrito.cambiar(item.clave, item.cantidad + 1)" :disabled="item.cantidad >= item.maximo" :aria-label="`Añadir una unidad de ${item.nombre}`">+</button>
                                </div>
                                <strong x-text="$precio(item.precio * item.cantidad)"></strong>
                            </div>
                        </div>
                        <button type="button" class="btn quitar" @click="$store.carrito.quitar(item.clave)" :aria-label="`Eliminar ${item.nombre}`"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    <div class="offcanvas-footer" x-show="$store.carrito.items.length" x-cloak>
        <p class="d-flex justify-content-between"><span>Subtotal</span><strong x-text="$precio($store.carrito.subtotal)"></strong></p>
        <a class="btn btn-principal w-100" href="{{ route('tienda.checkout', $plantilla) }}">Finalizar compra</a>
    </div>
</aside>
