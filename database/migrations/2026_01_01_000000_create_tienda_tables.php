<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('plantilla', 30)->index();
            $table->string('categoria', 60);
            $table->string('nombre');
            $table->string('slug');
            $table->string('resumen');
            $table->text('descripcion');
            $table->decimal('precio', 10, 2);
            $table->decimal('precio_antes', 10, 2)->nullable();
            $table->string('imagen');                  // ruta dentro de public/
            $table->string('opcion', 30)->nullable();  // «Talla», «Color», «Acabado»…
            $table->json('valores')->nullable();       // ["S", "M", "L"]
            $table->json('detalles');                  // {"Material": "Lino"}
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('destacado')->default(false);
            $table->timestamps();

            $table->unique(['plantilla', 'slug']);
        });

        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->uuid('codigo')->unique();          // va en la URL: no se puede adivinar
            $table->string('plantilla', 30);
            $table->string('nombre');
            $table->string('email');
            $table->string('telefono', 20);
            $table->string('direccion');
            $table->string('ciudad', 80);
            $table->string('pago', 20);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('envio', 10, 2);
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });

        Schema::create('pedido_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->cascadeOnDelete();
            $table->foreignId('producto_id')->nullable()->constrained('productos')->nullOnDelete();
            $table->string('nombre');
            $table->string('valor', 30)->nullable();
            $table->unsignedInteger('cantidad');
            $table->decimal('precio', 10, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedido_items');
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('productos');
    }
};
