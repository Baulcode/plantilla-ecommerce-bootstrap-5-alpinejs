# Plantilla ecommerce Bootstrap 5 y Alpine.js gratis para crear una tienda online

Tres plantillas de tienda online listas para usar con **Bootstrap 5**, **Alpine.js** y **Laravel**:
**Lienzo** (moda), **Voltaje** (tecnología) y **Rama** (hogar). Las tres incluyen portada, catálogo con
filtros, ficha de producto, carrito lateral y checkout que guarda los pedidos en la base de datos.

![Plantilla ecommerce Bootstrap 5 y Alpine.js: tres diseños de tienda online](docs/img/portada-plantilla-ecommerce-bootstrap-5-alpinejs.jpg)

## Plantillas

### Lienzo: moda y ropa (`/moda`)

Portada editorial, imágenes verticales grandes y selector de tallas.

| Portada | Catálogo | Producto |
|---|---|---|
| ![Portada de la plantilla ecommerce de moda Lienzo](docs/img/plantilla-moda-inicio.jpg) | ![Catálogo con filtros de la plantilla de moda](docs/img/plantilla-moda-catalogo.jpg) | ![Ficha de un vestido con selector de tallas](docs/img/plantilla-moda-producto.jpg) |

### Voltaje: tecnología (`/tecnologia`)

Menú lateral de categorías, ofertas a la vista y ficha técnica en las tarjetas.

| Portada | Catálogo | Producto |
|---|---|---|
| ![Portada de la plantilla ecommerce de tecnología Voltaje](docs/img/plantilla-tecnologia-inicio.jpg) | ![Catálogo con filtros de la plantilla de tecnología](docs/img/plantilla-tecnologia-catalogo.jpg) | ![Ficha de unos audífonos con especificaciones](docs/img/plantilla-tecnologia-producto.jpg) |

### Rama: hogar y decoración (`/hogar`)

Mosaico de ambientes, formas redondeadas y selector de acabados.

| Portada | Catálogo | Producto |
|---|---|---|
| ![Portada de la plantilla ecommerce de hogar Rama](docs/img/plantilla-hogar-inicio.jpg) | ![Catálogo con filtros de la plantilla de hogar](docs/img/plantilla-hogar-catalogo.jpg) | ![Ficha de un sillón con selector de tapiz](docs/img/plantilla-hogar-producto.jpg) |

## Características

- **Tres diseños** con su propia portada, colores y tipografías, sobre las mismas rutas y componentes.
- **Carrito con Alpine.js** guardado en `localStorage`, uno por plantilla, con barra de progreso para el envío gratis.
- **Catálogo** con búsqueda sin tildes, categorías, precio máximo, ofertas y orden, sin recargar la página.
- **Ficha de producto** con tallas, colores o acabados, cantidad y productos relacionados.
- **Checkout** con validación de Laravel, transferencia o pago contra entrega (sin pasarela de pago).
- **Precios seguros**: el servidor lee los precios de la base de datos y descuenta el stock dentro de una transacción.
- **SEO**: título, descripción y URL canónica por página, Open Graph y datos estructurados `Product`.
- **Accesible y responsive**: etiquetas, foco visible, navegación con teclado y `prefers-reduced-motion`.
- **Sin compilar y sin CDN**: Bootstrap, Alpine.js, iconos y fuentes están en `public/vendor`.
- 24 productos de ejemplo con ilustraciones SVG propias y 14 pruebas con PHPUnit.

## Requisitos

- PHP 8.3 o superior con las extensiones `pdo_sqlite` y `mbstring`
- Composer
- SQLite (o MySQL/MariaDB, cambiando `DB_CONNECTION` en `.env`)

No necesitas Node.js.

## Instalación

1. Clona el repositorio:
   ```bash
   git clone https://github.com/Baulcode/plantilla-ecommerce-bootstrap-5-alpinejs.git
   ```
2. Entra en la carpeta:
   ```bash
   cd plantilla-ecommerce-bootstrap-5-alpinejs
   ```
3. Instala las dependencias:
   ```bash
   composer install
   ```
4. Crea el archivo de entorno:
   ```bash
   cp .env.example .env
   ```
5. Genera la clave de la aplicación:
   ```bash
   php artisan key:generate
   ```
6. Crea la base de datos SQLite (si no existe):
   ```bash
   touch database/database.sqlite
   ```
7. Ejecuta las migraciones y carga los productos de ejemplo:
   ```bash
   php artisan migrate --seed
   ```
8. Arranca el servidor:
   ```bash
   php artisan serve
   ```
9. Abre `http://127.0.0.1:8000` y elige una plantilla. No hace falta iniciar sesión.

## Uso

| Qué cambiar | Dónde |
|---|---|
| Nombre, descripción, envío y moneda | `config/plantillas.php` |
| Colores, fuentes y esquinas | `public/css/moda.css`, `tecnologia.css`, `hogar.css` |
| Portada de cada tienda | `resources/views/tienda/inicio/` |
| Cabecera, pie y carrito | `resources/views/partials/` |
| Productos | `database/seeders/DatabaseSeeder.php` |
| Imágenes | `public/img/{plantilla}/` (SVG, JPG o WebP; la ruta va en `productos.imagen`) |

Si cambias la moneda, cambia también `priceCurrency` en `resources/views/tienda/producto.blade.php`.

### Pruebas

```bash
php artisan test
```

### Librerías incluidas

<a href="https://getbootstrap.com/" target="_blank" rel="noopener noreferrer">Bootstrap</a>,
<a href="https://icons.getbootstrap.com/" target="_blank" rel="noopener noreferrer">Bootstrap Icons</a> y
<a href="https://alpinejs.dev/" target="_blank" rel="noopener noreferrer">Alpine.js</a> (licencia MIT).
Fuentes Jost, Bodoni Moda, Archivo, Figtree y Young Serif (licencia OFL, en `public/vendor/fuentes`).

## Artículos relacionados

| Artículo | Enlace |
|---|---|
| Ventas flash y ofertas por tiempo limitado en Laravel | <a href="https://www.baulphp.com/download/ventas-flash-laravel/" target="_blank" rel="noopener noreferrer">Ver la descarga</a> |
| Checkout de una sola página en Laravel 12 | <a href="https://www.baulphp.com/blog/checkout-una-sola-pagina-laravel-12/" target="_blank" rel="noopener noreferrer">Leer el artículo</a> |
| Integrar Mercado Pago en Laravel 12 | <a href="https://www.baulphp.com/blog/integrar-mercado-pago-laravel-12/" target="_blank" rel="noopener noreferrer">Leer el artículo</a> |
| SEO para ecommerce | <a href="https://www.baulphp.com/blog/seo-para-ecommerce-posicionar-tienda-google/" target="_blank" rel="noopener noreferrer">Leer la guía</a> |

## Licencia

Proyecto de código abierto bajo la licencia <a href="https://opensource.org/licenses/MIT" target="_blank" rel="noopener noreferrer">MIT</a>.
