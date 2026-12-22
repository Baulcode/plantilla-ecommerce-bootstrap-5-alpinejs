<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->productos() as $plantilla => $productos) {
            foreach ($productos as [$imagen, $categoria, $nombre, $precio, $antes, $destacado, $stock, $opcion, $valores, $resumen, $descripcion, $detalles]) {
                Producto::updateOrCreate(['plantilla' => $plantilla, 'slug' => Str::slug($nombre)], [
                    'categoria' => $categoria,
                    'nombre' => $nombre,
                    'resumen' => $resumen,
                    'descripcion' => $descripcion,
                    'precio' => $precio,
                    'precio_antes' => $antes,
                    'imagen' => "img/{$plantilla}/{$imagen}.svg",
                    'opcion' => $opcion,
                    'valores' => $valores,
                    'detalles' => $detalles,
                    'stock' => $stock,
                    'destacado' => $destacado,
                ]);
            }
        }
    }

    /** imagen, categoría, nombre, precio, precio anterior, destacado, stock, opción, valores, resumen, descripción, detalles */
    private function productos(): array
    {
        $tallas = ['S', 'M', 'L', 'XL'];

        return [
            'moda' => [
                ['abrigo', 'Abrigos', 'Abrigo cruzado de lana', 489.00, null, true, 12, 'Talla', $tallas, 'Lana peinada, seis botones y largo a la rodilla.', 'Un abrigo de corte recto que cae sin marcar. La lana peinada abriga sin pesar y el forro completo deja que se deslice sobre cualquier jersey.', ['Material' => '80 % lana, 20 % poliamida', 'Forro' => 'Viscosa', 'Cuidado' => 'Lavado en seco']],
                ['vestido', 'Vestidos', 'Vestido midi granate', 259.00, 329.00, true, 9, 'Talla', $tallas, 'Escote en V, cintura marcada y falda con vuelo.', 'Se ajusta en la cintura y se abre en la falda para moverse con libertad. Funciona con sandalias en verano y con botas cuando refresca.', ['Material' => '100 % viscosa', 'Largo' => '118 cm en talla M', 'Cuidado' => 'Lavado a mano']],
                ['camisa', 'Camisas', 'Camisa blanca de lino', 169.00, null, true, 24, 'Talla', $tallas, 'Lino lavado, bolsillo en el pecho y corte amplio.', 'El lino viene prelavado, así que no encoge y es suave desde el primer día. Queda bien abierta sobre una camiseta o abotonada hasta arriba.', ['Material' => '100 % lino', 'Corte' => 'Amplio', 'Cuidado' => 'Lavado a 30 °C']],
                ['bolso', 'Accesorios', 'Bolso de mano de cuero', 349.00, null, true, 6, null, null, 'Cuero vacuno con solapa y cierre metálico.', 'Entran una tableta de 11 pulgadas, la billetera y las llaves. El cuero se oscurece con el uso y gana carácter con los años.', ['Material' => 'Cuero vacuno', 'Medidas' => '34 × 26 × 12 cm', 'Interior' => 'Dos bolsillos']],
                ['jersey', 'Punto', 'Jersey de punto azul', 199.00, null, false, 18, 'Talla', $tallas, 'Algodón grueso con cuello redondo acanalado.', 'Punto con textura que no se deforma. Los puños acanalados se quedan en su sitio cuando te remangas.', ['Material' => '100 % algodón', 'Corte' => 'Regular', 'Cuidado' => 'Secar en horizontal']],
                ['pantalon', 'Pantalones', 'Pantalón recto oliva', 189.00, 229.00, false, 15, 'Talla', ['28', '30', '32', '34', '36'], 'Sarga de algodón, tiro medio y pierna recta.', 'La sarga aguanta el uso diario y la pierna recta combina con zapatillas o zapatos. Lleva un poco de elastano para sentarse cómodo.', ['Material' => '98 % algodón, 2 % elastano', 'Tiro' => 'Medio', 'Cuidado' => 'Lavado a 30 °C']],
                ['falda', 'Faldas', 'Falda plisada mostaza', 179.00, null, false, 11, 'Talla', $tallas, 'Plisado permanente y cintura elástica.', 'El plisado va fijado con calor y no se pierde al lavar. La cintura es elástica por detrás y lisa por delante.', ['Material' => 'Poliéster reciclado', 'Largo' => '76 cm', 'Cuidado' => 'No planchar']],
                ['polo', 'Básicos', 'Polo negro de algodón', 69.00, null, false, 0, 'Talla', $tallas, 'Algodón pima de 200 g y cuello reforzado.', 'El básico que no se transparenta ni se estira. Algodón pima peruano con costura doble en mangas y bajo.', ['Material' => 'Algodón pima', 'Gramaje' => '200 g/m²', 'Cuidado' => 'Lavado a 30 °C']],
            ],
            'tecnologia' => [
                ['laptop', 'Laptops', 'Laptop Orbe 14', 3499.00, 3999.00, true, 8, 'Memoria', ['16 GB', '32 GB'], '14 pulgadas, 1,3 kg y 12 horas de batería.', 'Para trabajar todo el día sin cargador. La carcasa de aluminio pesa 1,3 kg y el teclado retroiluminado tiene recorrido de sobra para escribir mucho.', ['Pantalla' => '14" 2.8K', 'Disco' => 'SSD 512 GB', 'Batería' => '12 horas']],
                ['celular', 'Celulares', 'Celular Nube 5G', 1899.00, null, true, 14, 'Capacidad', ['128 GB', '256 GB'], 'Pantalla de 120 Hz y carga completa en 45 minutos.', 'Fotos nítidas de noche, pantalla fluida y una batería que llega al final del día. Incluye cable USB-C y funda.', ['Pantalla' => '6,4" 120 Hz', 'Cámara' => '50 MP', 'Batería' => '5000 mAh']],
                ['audifonos', 'Audio', 'Audífonos Eco Pro', 499.00, 649.00, true, 20, null, null, 'Cancelación de ruido y 40 horas de música.', 'Aíslan el ruido de la oficina o del bus y se pliegan para caber en la mochila. Se conectan a dos equipos a la vez.', ['Conexión' => 'Bluetooth 5.3', 'Batería' => '40 horas', 'Peso' => '250 g']],
                ['monitor', 'Monitores', 'Monitor Plano 27', 1199.00, null, true, 7, null, null, 'QHD de 27 pulgadas con USB-C de 65 W.', 'Un solo cable lleva la imagen y carga la laptop. La base regula altura, giro e inclinación.', ['Resolución' => '2560 × 1440', 'Panel' => 'IPS 100 Hz', 'Puertos' => 'USB-C, HDMI']],
                ['reloj', 'Relojes', 'Reloj Pulso 2', 599.00, 749.00, false, 16, 'Correa', ['Coral', 'Negro'], 'GPS, ritmo cardíaco y siete días de batería.', 'Registra tus entrenamientos sin llevar el celular. Es resistente al agua y avisa de llamadas y mensajes.', ['GPS' => 'Integrado', 'Batería' => '7 días', 'Agua' => '5 ATM']],
                ['parlante', 'Audio', 'Parlante Torre Mini', 329.00, null, false, 22, null, null, 'Sonido de 30 W para interior y terraza.', 'Llena una sala mediana y resiste salpicaduras. Puedes emparejar dos para tener estéreo.', ['Potencia' => '30 W', 'Batería' => '15 horas', 'Agua' => 'IPX5']],
                ['teclado', 'Accesorios', 'Teclado mecánico K75', 279.00, null, false, 19, 'Interruptor', ['Lineal', 'Táctil'], 'Compacto, inalámbrico y con teclas intercambiables.', 'Deja espacio libre en el escritorio sin perder las flechas. Funciona por cable o Bluetooth con tres equipos.', ['Distribución' => 'Español', 'Conexión' => 'USB-C, Bluetooth', 'Batería' => '4 semanas']],
                ['mouse', 'Accesorios', 'Mouse silencioso M1', 89.00, 119.00, false, 35, null, null, 'Clic silencioso y sensor de 4000 DPI.', 'Forma ambidiestra, clic casi inaudible y una pila que dura un año. Funciona sobre casi cualquier superficie.', ['Sensor' => '4000 DPI', 'Conexión' => 'Bluetooth, 2,4 GHz', 'Pila' => '12 meses']],
            ],
            'hogar' => [
                ['sillon', 'Sala', 'Sillón Bosque', 1290.00, 1490.00, true, 5, 'Tapiz', ['Verde', 'Arena'], 'Respaldo alto y tapiz lavable.', 'Un sillón para leer sin mirar la hora. La estructura es de madera maciza y las fundas se quitan para lavarlas.', ['Medidas' => '82 × 86 × 98 cm', 'Estructura' => 'Pino macizo', 'Montaje' => 'Solo las patas']],
                ['lampara', 'Iluminación', 'Lámpara de pie Farol', 349.00, null, true, 13, null, null, 'Luz cálida con pantalla de lino mostaza.', 'La pantalla de lino suaviza la luz y la base pesada evita que se vuelque. El interruptor va en el cable, a mano.', ['Altura' => '152 cm', 'Foco' => 'E27, no incluido', 'Cable' => '2 m']],
                ['mesa', 'Sala', 'Mesa de centro Roble', 690.00, null, true, 6, 'Acabado', ['Natural', 'Nogal'], 'Tablero de roble con cantos redondeados.', 'Los cantos redondeados son amables con las rodillas y los niños. El aceite de acabado se renueva en casa con un paño.', ['Medidas' => '110 × 60 × 42 cm', 'Material' => 'Roble', 'Montaje' => '15 minutos']],
                ['maceta', 'Decoración', 'Maceta blanca Patio', 89.00, null, true, 28, 'Tamaño', ['Mediana', 'Grande'], 'Cerámica esmaltada con plato incluido.', 'Tiene agujero de drenaje y un plato que recoge el agua. La planta de la imagen no está incluida.', ['Material' => 'Cerámica', 'Diámetro' => '22 o 28 cm', 'Uso' => 'Interior y exterior']],
                ['silla', 'Comedor', 'Silla Miel', 279.00, 339.00, false, 16, null, null, 'Asiento curvo y patas de haya.', 'El respaldo curvo acompaña la espalda en las sobremesas largas. Se vende por unidad y aguanta 120 kg.', ['Altura del asiento' => '45 cm', 'Material' => 'Haya y polipropileno', 'Carga' => '120 kg']],
                ['espejo', 'Decoración', 'Espejo orgánico Lago', 420.00, null, false, 9, null, null, 'Marco de madera con forma irregular.', 'Refleja luz y agranda pasillos estrechos. Se cuelga en vertical o en horizontal con los herrajes incluidos.', ['Medidas' => '60 × 95 cm', 'Marco' => 'Fresno', 'Peso' => '7 kg']],
                ['jarron', 'Decoración', 'Jarrón Terracota', 129.00, null, false, 21, null, null, 'Barro cocido y pintado a mano.', 'Cada pieza se pinta a mano, por lo que las líneas nunca salen iguales. Es impermeable: sirve para flores frescas.', ['Altura' => '34 cm', 'Material' => 'Terracota', 'Cuidado' => 'Paño húmedo']],
                ['cojin', 'Textiles', 'Cojín Salvia a rayas', 79.00, 99.00, false, 30, null, null, 'Funda de algodón con relleno incluido.', 'Funda tejida con rayas de distinto grosor y cierre oculto. Se lava en la máquina y no pierde el color.', ['Medidas' => '50 × 50 cm', 'Funda' => '100 % algodón', 'Relleno' => 'Fibra reciclada']],
            ],
        ];
    }
}
