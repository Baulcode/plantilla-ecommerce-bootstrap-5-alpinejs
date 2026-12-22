<x-tienda-layout titulo="Finalizar compra" :indexar="false">
    <div class="container-xxl seccion" x-data="checkout('{{ route('tienda.pedidos.store', $plantilla) }}')">
        <h1>Finalizar compra</h1>

        <div class="text-center py-5" x-show="!$store.carrito.items.length && !enviando" x-cloak>
            <p>Tu carrito está vacío.</p>
            <a class="btn btn-principal" href="{{ route('tienda.catalogo', $plantilla) }}">Ver productos</a>
        </div>

        <form class="row g-4 g-lg-5" novalidate @submit.prevent="enviar()" x-show="$store.carrito.items.length" x-cloak>
            <div class="col-lg-7">
                <h2 class="titulo-seccion">Datos de entrega</h2>
                <div class="row g-3 mb-5">
                    @foreach ([
                        ['nombre', 'Nombre y apellido', 'text', 'name', 'col-12'],
                        ['email', 'Correo', 'email', 'email', 'col-sm-7'],
                        ['telefono', 'Teléfono', 'tel', 'tel', 'col-sm-5'],
                        ['direccion', 'Dirección', 'text', 'street-address', 'col-sm-7'],
                        ['ciudad', 'Ciudad', 'text', 'address-level2', 'col-sm-5'],
                    ] as [$campo, $etiqueta, $tipo, $autocompletar, $ancho])
                        <div class="{{ $ancho }}">
                            <label class="form-label" for="{{ $campo }}">{{ $etiqueta }}</label>
                            <input class="form-control" id="{{ $campo }}" type="{{ $tipo }}" autocomplete="{{ $autocompletar }}" x-model="datos.{{ $campo }}" @input="delete errores.{{ $campo }}" :class="errores.{{ $campo }} && 'is-invalid'" :aria-invalid="Boolean(errores.{{ $campo }})" aria-describedby="error-{{ $campo }}">
                            <p class="error" id="error-{{ $campo }}" x-text="errores.{{ $campo }}?.[0]"></p>
                        </div>
                    @endforeach
                </div>
                <fieldset class="pagos">
                    <legend class="titulo-seccion">Forma de pago</legend>
                    @foreach ($pagos as $clave => $pago)
                        <label class="pago" for="pago-{{ $clave }}">
                            <input class="form-check-input" type="radio" name="pago" id="pago-{{ $clave }}" value="{{ $clave }}" x-model="datos.pago"> {{ $pago }}
                        </label>
                    @endforeach
                </fieldset>
            </div>
            <div class="col-lg-5">
                <div class="resumen">
                    <h2 class="titulo-seccion">Resumen</h2>
                    <ul class="list-unstyled">
                        <template x-for="item in $store.carrito.items" :key="item.clave">
                            <li class="linea">
                                <img :src="item.imagen" alt="" width="60" height="70">
                                <div class="flex-grow-1">
                                    <span x-text="item.nombre"></span>
                                    <p class="small mb-0" x-text="[item.valor, `Cantidad: ${item.cantidad}`].filter(Boolean).join(', ')"></p>
                                </div>
                                <strong x-text="$precio(item.precio * item.cantidad)"></strong>
                            </li>
                        </template>
                    </ul>
                    <dl class="totales">
                        <div><dt>Subtotal</dt><dd x-text="$precio($store.carrito.subtotal)"></dd></div>
                        <div><dt>Envío</dt><dd x-text="$store.carrito.envio ? $precio($store.carrito.envio) : 'Gratis'"></dd></div>
                        <div class="total"><dt>Total</dt><dd x-text="$precio($store.carrito.total)"></dd></div>
                    </dl>
                    <p class="error" role="alert" x-show="general" x-text="general"></p>
                    <button class="btn btn-principal w-100" type="submit" :disabled="enviando" x-text="enviando ? 'Enviando pedido…' : 'Confirmar pedido'">Confirmar pedido</button>
                </div>
            </div>
        </form>
    </div>
</x-tienda-layout>
