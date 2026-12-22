/* Componentes de Alpine.js de la tienda. Los datos llegan en window.TIENDA (ver el layout). */
document.addEventListener('alpine:init', () => {
    const { plantilla, moneda, envio, envioGratis } = window.TIENDA;

    const formato = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    Alpine.magic('precio', () => (valor) => `${moneda} ${formato.format(valor)}`);

    // Carrito: se guarda en localStorage, uno por plantilla
    Alpine.store('carrito', {
        items: Alpine.$persist([]).as(`carrito-${plantilla}`),
        aviso: '',

        agregar(producto, valor = null, cantidad = 1) {
            const clave = `${producto.id}|${valor ?? ''}`;
            const item = this.items.find((i) => i.clave === clave);
            if (item) {
                this.cambiar(clave, item.cantidad + cantidad);
            } else {
                this.items.push({
                    clave, valor, cantidad,
                    id: producto.id, nombre: producto.nombre, precio: producto.precio,
                    imagen: producto.imagen, url: producto.url, maximo: Math.min(producto.stock, 20),
                });
            }
            this.aviso = `${producto.nombre} añadido al carrito`;
            bootstrap.Offcanvas.getOrCreateInstance('#carrito').show();
        },
        cambiar(clave, cantidad) {
            const item = this.items.find((i) => i.clave === clave);
            if (item) item.cantidad = Math.min(Math.max(1, Number(cantidad) || 1), item.maximo);
        },
        quitar(clave) {
            this.items = this.items.filter((i) => i.clave !== clave);
        },
        vaciar() {
            this.items = [];
        },

        get cantidad() { return this.items.reduce((n, i) => n + i.cantidad, 0); },
        get subtotal() { return this.items.reduce((n, i) => n + Math.round(i.precio * 100) * i.cantidad, 0) / 100; },
        get envio() { return this.subtotal === 0 || this.subtotal >= envioGratis ? 0 : envio; },
        get total() { return this.subtotal + this.envio; },
        get faltaEnvioGratis() { return Math.max(0, envioGratis - this.subtotal); },
        get progresoEnvio() { return Math.min(100, (this.subtotal / envioGratis) * 100); },
    });

    // Filtros del catálogo: las tarjetas ya vienen en el HTML; Alpine solo las muestra, oculta y ordena
    Alpine.data('catalogo', (productos, precioMaximo) => ({
        productos,
        precioMaximo,
        busqueda: '',
        categorias: [],
        precio: precioMaximo,
        soloOfertas: false,
        orden: 'destacados',

        init() {
            const parametros = new URLSearchParams(location.search);
            this.busqueda = parametros.get('q') ?? '';
            this.categorias = parametros.getAll('categoria');
            this.soloOfertas = parametros.has('ofertas');
        },
        normalizar(texto) {
            return texto.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        },
        get visibles() {
            const q = this.normalizar(this.busqueda.trim());
            const orden = {
                destacados: () => 0,
                menor: (a, b) => a.precio - b.precio,
                mayor: (a, b) => b.precio - a.precio,
                nombre: (a, b) => a.nombre.localeCompare(b.nombre, 'es'),
            }[this.orden];

            return this.productos
                .filter((p) => (!q || this.normalizar(`${p.nombre} ${p.categoria}`).includes(q))
                    && (!this.categorias.length || this.categorias.includes(p.categoria))
                    && p.precio <= this.precio
                    && (!this.soloOfertas || p.oferta))
                .sort(orden)
                .map((p) => p.id);
        },
        posicion(id) { return this.visibles.indexOf(id); },
        limpiar() {
            this.busqueda = '';
            this.categorias = [];
            this.precio = this.precioMaximo;
            this.soloOfertas = false;
        },
    }));

    // Ficha del producto: opción (talla, color…) y cantidad
    Alpine.data('ficha', (producto, valores) => ({
        producto,
        valor: null,
        cantidad: 1,
        faltaValor: false,

        agregar() {
            this.faltaValor = Boolean(valores) && !this.valor;
            if (this.faltaValor) return;
            this.$store.carrito.agregar(this.producto, this.valor, this.cantidad);
        },
    }));

    // Checkout: envía el pedido y muestra los errores de validación de Laravel
    Alpine.data('checkout', (url) => ({
        datos: { nombre: '', email: '', telefono: '', direccion: '', ciudad: '', pago: 'transferencia' },
        errores: {},
        general: '',
        enviando: false,

        async enviar() {
            const carrito = this.$store.carrito;
            this.enviando = true;
            this.errores = {};
            this.general = '';
            try {
                const respuesta = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        ...this.datos,
                        total: carrito.total,
                        items: carrito.items.map(({ id, valor, cantidad }) => ({ id, valor, cantidad })),
                    }),
                });
                const json = await respuesta.json();
                if (respuesta.ok) {
                    carrito.vaciar();
                    location.assign(json.url);
                    return;
                }
                this.errores = json.errors ?? {};
                const delCarrito = Object.keys(this.errores).find((campo) => campo.startsWith('items') || campo === 'total');
                this.general = delCarrito
                    ? this.errores[delCarrito][0]
                    : (json.errors ? 'Revisa los campos marcados.' : 'No pudimos registrar el pedido. Recarga la página e inténtalo de nuevo.');
            } catch {
                this.general = 'No hay conexión con la tienda. Inténtalo de nuevo en unos segundos.';
            }
            this.enviando = false;
        },
    }));
});
