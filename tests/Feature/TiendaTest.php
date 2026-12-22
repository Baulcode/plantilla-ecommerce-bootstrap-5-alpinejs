<?php

namespace Tests\Feature;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TiendaTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public static function plantillas(): array
    {
        return ['moda' => ['moda'], 'tecnologia' => ['tecnologia'], 'hogar' => ['hogar']];
    }

    private function producto(string $slug): Producto
    {
        return Producto::where('slug', $slug)->firstOrFail();
    }

    private function datos(array $items, float $total, array $extra = []): array
    {
        return [
            'nombre' => 'Ana Pérez', 'email' => 'ana@ejemplo.com', 'telefono' => '999 888 777',
            'direccion' => 'Av. Principal 123', 'ciudad' => 'Lima', 'pago' => 'transferencia',
            'items' => $items, 'total' => $total, ...$extra,
        ];
    }

    public function test_el_selector_enlaza_las_tres_plantillas(): void
    {
        $this->get('/')->assertOk()->assertSee(['Lienzo', 'Voltaje', 'Rama']);
    }

    #[DataProvider('plantillas')]
    public function test_se_ven_todas_las_paginas(string $plantilla): void
    {
        $this->get("/{$plantilla}")->assertOk()->assertSee("css/{$plantilla}.css");
        $this->get("/{$plantilla}/checkout")->assertOk()->assertSee('noindex');

        $catalogo = $this->get("/{$plantilla}/productos")->assertOk();
        foreach (Producto::where('plantilla', $plantilla)->get() as $producto) {
            $catalogo->assertSee($producto->nombre);
            $this->assertFileExists(public_path($producto->imagen));
            $this->get($producto->url())->assertOk()->assertSee($producto->descripcion)->assertSee('application/ld+json', false);
        }
    }

    public function test_plantilla_inexistente_o_producto_de_otra_plantilla_da_404(): void
    {
        $this->get('/otra')->assertNotFound();
        $this->get('/hogar/productos/laptop-orbe-14')->assertNotFound();
    }

    public function test_crea_el_pedido_con_precios_de_la_base_de_datos_y_descuenta_stock(): void
    {
        $camisa = $this->producto('camisa-blanca-de-lino');

        $url = $this->postJson('/moda/pedidos', $this->datos([['id' => $camisa->id, 'valor' => 'M', 'cantidad' => 1, 'precio' => 1]], 184))
            ->assertCreated()->json('url');

        $pedido = Pedido::with('items')->sole();
        $this->assertEquals(169, $pedido->subtotal);
        $this->assertEquals(15, $pedido->envio);
        $this->assertEquals(184, $pedido->total);
        $this->assertSame('M', $pedido->items[0]->valor);
        $this->assertSame($camisa->stock - 1, $camisa->fresh()->stock);
        $this->get($url)->assertOk()->assertSee('Camisa blanca de lino');
        $this->get("/hogar/pedidos/{$pedido->codigo}")->assertNotFound();
        $this->get("/moda/pedidos/{$pedido->id}")->assertNotFound();
    }

    public function test_envio_gratis_desde_el_minimo(): void
    {
        $bolso = $this->producto('bolso-de-mano-de-cuero');

        $this->postJson('/moda/pedidos', $this->datos([['id' => $bolso->id, 'cantidad' => 1]], 349))->assertCreated();
        $this->assertEquals(0, Pedido::sole()->envio);
    }

    public function test_rechaza_un_total_manipulado(): void
    {
        $bolso = $this->producto('bolso-de-mano-de-cuero');

        $this->postJson('/moda/pedidos', $this->datos([['id' => $bolso->id, 'cantidad' => 1]], 1))->assertJsonValidationErrors('items');
        $this->assertSame(0, Pedido::count());
        $this->assertSame($bolso->stock, $bolso->fresh()->stock);
    }

    public function test_sin_stock_suficiente_no_descuenta_nada(): void
    {
        $bolso = $this->producto('bolso-de-mano-de-cuero');
        $camisa = $this->producto('camisa-blanca-de-lino');

        $this->postJson('/moda/pedidos', $this->datos([
            ['id' => $camisa->id, 'valor' => 'M', 'cantidad' => 1],
            ['id' => $bolso->id, 'cantidad' => $bolso->stock + 1],
        ], 2612))->assertJsonValidationErrors('items');

        $this->assertSame($camisa->stock, $camisa->fresh()->stock);
    }

    public function test_rechaza_tallas_inexistentes_y_productos_de_otra_plantilla(): void
    {
        $camisa = $this->producto('camisa-blanca-de-lino');
        $mouse = $this->producto('mouse-silencioso-m1');

        $this->postJson('/moda/pedidos', $this->datos([['id' => $camisa->id, 'valor' => 'XXS', 'cantidad' => 1]], 184))->assertJsonValidationErrors('items');
        $this->postJson('/moda/pedidos', $this->datos([['id' => $camisa->id, 'cantidad' => 1]], 184))->assertJsonValidationErrors('items');
        $this->postJson('/moda/pedidos', $this->datos([['id' => $mouse->id, 'cantidad' => 1]], 104))->assertJsonValidationErrors('items');
    }

    public function test_valida_los_datos_de_entrega(): void
    {
        $this->postJson('/moda/pedidos', ['items' => []])
            ->assertJsonValidationErrors(['nombre', 'email', 'telefono', 'direccion', 'ciudad', 'pago', 'items']);
    }
}
