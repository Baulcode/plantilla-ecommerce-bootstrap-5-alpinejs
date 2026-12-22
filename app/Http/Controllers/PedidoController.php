<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarPedidoRequest;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PedidoController extends Controller
{
    public function create(string $plantilla): View
    {
        return view('tienda.checkout', ['pagos' => Pedido::PAGOS]);
    }

    /**
     * El carrito vive en el navegador, así que solo se aceptan ids, valores y cantidades.
     * Los precios se leen siempre de la base de datos.
     */
    public function store(GuardarPedidoRequest $request, string $plantilla): JsonResponse
    {
        $datos = $request->validated();

        $pedido = DB::transaction(function () use ($datos, $plantilla) {
            $productos = Producto::where('plantilla', $plantilla)
                ->whereIn('id', array_column($datos['items'], 'id'))
                ->get()
                ->keyBy('id');

            $lineas = [];
            $subtotal = 0; // en céntimos, para no acumular errores de redondeo

            foreach ($datos['items'] as $item) {
                $producto = $productos->get($item['id']);
                $valor = $item['valor'] ?? null;

                if (! $producto || ! $this->valorValido($producto, $valor)) {
                    $this->rechazar('Un producto del carrito ya no está disponible. Quítalo y vuelve a añadirlo.');
                }

                // Descuenta el stock solo si alcanza, en una única sentencia
                $reservado = Producto::whereKey($producto->id)
                    ->where('stock', '>=', $item['cantidad'])
                    ->decrement('stock', $item['cantidad']);

                if (! $reservado) {
                    $this->rechazar("No hay stock suficiente de «{$producto->nombre}».");
                }

                $subtotal += (int) round($producto->precio * 100) * $item['cantidad'];
                $lineas[] = [
                    'producto_id' => $producto->id,
                    'nombre' => $producto->nombre,
                    'valor' => $valor,
                    'cantidad' => $item['cantidad'],
                    'precio' => $producto->precio,
                ];
            }

            $envio = $subtotal >= config('plantillas.envio_gratis') * 100
                ? 0
                : (int) round(config('plantillas.envio') * 100);

            // Si un precio cambió desde que se añadió al carrito, el cliente debe verlo antes de comprar
            if ((int) round($datos['total'] * 100) !== $subtotal + $envio) {
                $this->rechazar('Algún precio ha cambiado. Quita los productos y vuelve a añadirlos para ver el total actual.');
            }

            $pedido = Pedido::create([
                ...collect($datos)->only(['nombre', 'email', 'telefono', 'direccion', 'ciudad', 'pago']),
                'plantilla' => $plantilla,
                'subtotal' => $subtotal / 100,
                'envio' => $envio / 100,
                'total' => ($subtotal + $envio) / 100,
            ]);
            $pedido->items()->createMany($lineas);

            return $pedido;
        });

        return response()->json(['url' => route('tienda.pedido', [$plantilla, $pedido])], 201);
    }

    public function show(string $plantilla, Pedido $pedido): View
    {
        abort_unless($pedido->plantilla === $plantilla, 404);

        return view('tienda.pedido', ['pedido' => $pedido->load('items')]);
    }

    private function valorValido(Producto $producto, ?string $valor): bool
    {
        return $producto->valores ? in_array($valor, $producto->valores, true) : $valor === null;
    }

    /** Al lanzar la excepción, la transacción se deshace y el stock vuelve a su sitio. */
    private function rechazar(string $mensaje): never
    {
        throw ValidationException::withMessages(['items' => $mensaje]);
    }
}
