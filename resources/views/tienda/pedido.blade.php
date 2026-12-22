<x-tienda-layout titulo="Pedido recibido" :indexar="false">
    <div class="container-xxl seccion">
        <div class="resumen mx-auto" style="max-width: 640px">
            <h1>Recibimos tu pedido</h1>
            <p>Gracias, {{ $pedido->nombre }}. Tu pedido es el número <strong>{{ $pedido->id }}</strong> y lo enviaremos a {{ $pedido->direccion }}, {{ $pedido->ciudad }}.</p>
            <ul class="list-unstyled">
                @foreach ($pedido->items as $item)
                    <li class="linea">
                        <div class="flex-grow-1">{{ $item->nombre }}
                            <p class="small mb-0">{{ collect([$item->valor, "Cantidad: {$item->cantidad}"])->filter()->implode(', ') }}</p>
                        </div>
                        <strong>@precio($item->precio * $item->cantidad)</strong>
                    </li>
                @endforeach
            </ul>
            <dl class="totales">
                <div><dt>Forma de pago</dt><dd>{{ App\Models\Pedido::PAGOS[$pedido->pago] }}</dd></div>
                <div><dt>Envío</dt><dd>@if ($pedido->envio > 0) @precio($pedido->envio) @else Gratis @endif</dd></div>
                <div class="total"><dt>Total</dt><dd>@precio($pedido->total)</dd></div>
            </dl>
            <a class="btn btn-principal" href="{{ route('tienda.catalogo', $plantilla) }}">Seguir comprando</a>
        </div>
    </div>
</x-tienda-layout>
