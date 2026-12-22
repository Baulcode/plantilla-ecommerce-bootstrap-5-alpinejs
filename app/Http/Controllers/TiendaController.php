<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\View\View;

class TiendaController extends Controller
{
    public function plantillas(): View
    {
        return view('welcome', ['plantillas' => config('plantillas.disponibles')]);
    }

    public function inicio(string $plantilla): View
    {
        $productos = Producto::where('plantilla', $plantilla)->orderBy('id')->get();

        return view("tienda.inicio.{$plantilla}", [
            'productos' => $productos,
            'destacados' => $productos->where('destacado', true)->values(),
            'ofertas' => $productos->filter(fn (Producto $p) => $p->descuento() !== null)->values(),
            'categorias' => $productos->countBy('categoria'),
        ]);
    }

    public function catalogo(string $plantilla): View
    {
        $productos = Producto::where('plantilla', $plantilla)->orderBy('id')->get();

        return view('tienda.catalogo', [
            'productos' => $productos,
            'categorias' => $productos->countBy('categoria'),
            'precioMaximo' => (int) ceil((float) $productos->max('precio')),
        ]);
    }

    public function producto(string $plantilla, string $slug): View
    {
        $producto = Producto::where('plantilla', $plantilla)->where('slug', $slug)->firstOrFail();

        return view('tienda.producto', [
            'producto' => $producto,
            'relacionados' => Producto::where('plantilla', $plantilla)
                ->whereKeyNot($producto->id)
                ->orderByRaw('categoria = ? desc', [$producto->categoria])
                ->orderBy('id')
                ->take(4)
                ->get(),
        ]);
    }
}
