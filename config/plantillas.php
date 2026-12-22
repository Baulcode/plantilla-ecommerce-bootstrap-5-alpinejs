<?php

/*
|--------------------------------------------------------------------------
| Plantillas de la tienda
|--------------------------------------------------------------------------
|
| Cada clave es una plantilla y también la primera parte de su URL (/moda, /tecnologia, /hogar).
| Los colores y las fuentes están en public/css/{clave}.css y la portada en
| resources/views/tienda/inicio/{clave}.blade.php.
|
*/

return [

    'envio' => 15.00,          // costo de envío
    'envio_gratis' => 299.00,  // compra mínima para envío gratis
    'moneda' => 'S/',

    'disponibles' => [
        'moda' => [
            'nombre' => 'Lienzo',
            'rubro' => 'Moda y ropa',
            'descripcion' => 'Ropa de líneas simples en algodón, lino y lana. Compra online con envío a todo el país.',
            'resumen' => 'Portada editorial, imágenes verticales grandes y selector de tallas.',
        ],
        'tecnologia' => [
            'nombre' => 'Voltaje',
            'rubro' => 'Tecnología',
            'descripcion' => 'Laptops, celulares, audio y accesorios con garantía de 12 meses y envío a todo el país.',
            'resumen' => 'Menú lateral de categorías, ofertas a la vista y ficha técnica en cada tarjeta.',
        ],
        'hogar' => [
            'nombre' => 'Rama',
            'rubro' => 'Hogar y decoración',
            'descripcion' => 'Muebles, lámparas y objetos para tu casa. Compra online con envío a todo el país.',
            'resumen' => 'Mosaico de ambientes, formas redondeadas y selector de acabados.',
        ],
    ],

];
