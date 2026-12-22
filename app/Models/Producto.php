<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'precio_antes' => 'decimal:2',
            'valores' => 'array',
            'detalles' => 'array',
            'destacado' => 'boolean',
        ];
    }

    public function descuento(): ?int
    {
        if (! $this->precio_antes || $this->precio_antes <= $this->precio) {
            return null;
        }

        return (int) round(100 - $this->precio * 100 / $this->precio_antes);
    }

    public function url(): string
    {
        return route('tienda.producto', [$this->plantilla, $this->slug]);
    }

    /** Datos que necesita Alpine.js para el carrito y los filtros. */
    public function paraAlpine(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'categoria' => $this->categoria,
            'precio' => (float) $this->precio,
            'imagen' => asset($this->imagen),
            'url' => $this->url(),
            'stock' => $this->stock,
            'oferta' => $this->descuento() !== null,
        ];
    }
}
