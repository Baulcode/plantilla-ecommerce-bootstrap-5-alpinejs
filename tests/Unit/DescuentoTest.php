<?php

namespace Tests\Unit;

use App\Models\Producto;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DescuentoTest extends TestCase
{
    #[DataProvider('descuentos')]
    public function test_calcula_el_descuento(string $precio, ?string $antes, ?int $esperado): void
    {
        $producto = (new Producto)->forceFill(['precio' => $precio, 'precio_antes' => $antes]);

        $this->assertSame($esperado, $producto->descuento());
    }

    public static function descuentos(): array
    {
        return [
            'sin precio anterior' => ['100.00', null, null],
            'rebajado' => ['75.00', '100.00', 25],
            'precio anterior menor' => ['100.00', '90.00', null],
        ];
    }
}
