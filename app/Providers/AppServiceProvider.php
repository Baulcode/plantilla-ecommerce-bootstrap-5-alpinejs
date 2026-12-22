<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // $plantilla (clave) y $tienda (sus datos) disponibles en todas las vistas de la tienda
        View::composer(['tienda.*', 'components.*', 'partials.*'], function ($view) {
            $clave = request()->route('plantilla');
            $view->with('plantilla', $clave)->with('tienda', config("plantillas.disponibles.{$clave}"));
        });

        // @precio(1234.5) → S/ 1,234.50
        Blade::directive('precio', fn ($valor) => "<?php echo e(config('plantillas.moneda').' '.number_format((float) ({$valor}), 2)); ?>");
    }
}
