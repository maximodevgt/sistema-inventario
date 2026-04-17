@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">🧾 Registrar Venta</h2>

    <div class="d-flex gap-2">
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
            📋 Ver historial
        </a>

        <a href="{{ route('ventas.cierre') }}" class="btn btn-warning">
            📊 Cierre diario
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <strong>Éxito:</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Error:</strong> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Corrige estos errores:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div id="alertaLinea" class="alert alert-danger d-none"></div>

                <form action="{{ route('ventas.store') }}" method="POST" id="formVenta">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nombre del cliente</label>
                        <input
                            type="text"
                            name="cliente"
                            class="form-control"
                            placeholder="Ej: Juan Pérez o deja vacío para Consumidor Final"
                            value="{{ old('cliente') }}"
                        >
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Filtrar por categoría</label>
                            <select id="filtroCategoria" class="form-select">
                                <option value="">Todas las categorías</option>
                                @php
                                    $categoriasUnicas = $productos->pluck('categoria')->unique()->filter()->sort();
                                @endphp
                                @foreach($categoriasUnicas as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-bold">¿Qué producto buscas?</label>
                            <input
                                type="text"
                                id="buscadorProducto"
                                class="form-control"
                                placeholder="Escribe marca, modelo o color (ej: Batman, Chenson, Rojo)"
                                autocomplete="off"
                            >
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-bold">Producto</label>
                            <select id="producto_id" class="form-select">
                                <option value="">Seleccione un producto</option>
                                @foreach($productos as $producto)
                                    <option
                                        value="{{ $producto->id }}"
                                        data-nombre="{{ $producto->nombre }}"
                                        data-modelo="{{ $producto->modelo }}"
                                        data-color="{{ $producto->color }}"
                                        data-categoria="{{ $producto->categoria }}"
                                        data-precio="{{ $producto->precio }}"
                                        data-stock="{{ $producto->stock }}"
                                    >
                                        {{ $producto->nombre }} - {{ $producto->modelo }} - {{ $producto->color }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" id="contadorProductos"></small>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-bold">Cantidad</label>
                            <input type="number" id="cantidad" class="form-control" min="1" value="1">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Total</label>
                            <input type="text" id="total_linea" class="form-control" readonly value="Q 0.00">
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-success w-100" id="btnAgregar">
                                Agregar
                            </button>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm bg-light">
                                <div class="card-body text-center">
                                    <small class="text-muted text-uppercase d-block mb-1">Categoría</small>
                                    <h6 class="mb-0" id="infoCategoria">-</h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm bg-light">
                                <div class="card-body text-center">
                                    <small class="text-muted text-uppercase d-block mb-1">Precio</small>
                                    <h6 class="mb-0">Q <span id="infoPrecio">0.00</span></h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm bg-light">
                                <div class="card-body text-center">
                                    <small class="text-muted text-uppercase d-block mb-1">Stock</small>
                                    <h6 class="mb-0" id="infoStock">0</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle" id="tablaDetalle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-center">Precio original</th>
                                    <th class="text-center">Aplicar descuento</th>
                                    <th class="text-center">Subtotal</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="filaVacia">
                                    <td colspan="7" class="text-center">No hay productos</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mb-4 text-end">
                        <div class="text-muted" id="bloqueAhorro" style="display:none;">
                            <small>Subtotal: Q <span id="subtotalGeneral">0.00</span></small><br>
                            <small class="text-danger">Descuento aplicado: -Q <span id="descuentoGeneral">0.00</span></small>
                        </div>
                        <h3 class="fw-bold text-success mt-2">
                            TOTAL: Q <span id="totalGeneral">0.00</span>
                        </h3>
                    </div>

                    <button type="submit" class="btn btn-primary" id="btnGuardarVenta" disabled>
                        💰 Registrar venta
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
    let carrito = [];

    const productoSelect = document.getElementById('producto_id');
    const cantidadInput = document.getElementById('cantidad');
    const totalLinea = document.getElementById('total_linea');
    const tabla = document.querySelector('#tablaDetalle tbody');
    const totalGeneral = document.getElementById('totalGeneral');
    const subtotalGeneral = document.getElementById('subtotalGeneral');
    const descuentoGeneral = document.getElementById('descuentoGeneral');
    const bloqueAhorro = document.getElementById('bloqueAhorro');
    const btnGuardar = document.getElementById('btnGuardarVenta');
    const alertaLinea = document.getElementById('alertaLinea');

    const infoCategoria = document.getElementById('infoCategoria');
    const infoPrecio = document.getElementById('infoPrecio');
    const infoStock = document.getElementById('infoStock');

    const filtroCategoria = document.getElementById('filtroCategoria');
    const buscadorProducto = document.getElementById('buscadorProducto');
    const contadorProductos = document.getElementById('contadorProductos');

    const todasLasOpciones = Array.from(productoSelect.options).slice(1);

    function formato(numero) {
        return new Intl.NumberFormat('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(numero);
    }

    function mostrarAlerta(msg) {
        alertaLinea.textContent = msg;
        alertaLinea.classList.remove('d-none');
    }

    function ocultarAlerta() {
        alertaLinea.textContent = '';
        alertaLinea.classList.add('d-none');
    }

    function filtrarProductos() {
        const categoriaSeleccionada = filtroCategoria.value.toLowerCase();
        const textoBusqueda = buscadorProducto.value.toLowerCase().trim();

        productoSelect.innerHTML = '<option value="">Seleccione un producto</option>';
        let visibles = 0;

        todasLasOpciones.forEach(opcion => {
            const cat = (opcion.dataset.categoria || '').toLowerCase();
            const nombre = (opcion.dataset.nombre || '').toLowerCase();
            const modelo = (opcion.dataset.modelo || '').toLowerCase();
            const color = (opcion.dataset.color || '').toLowerCase();
            const textoCompleto = `${nombre} ${modelo} ${color} ${cat}`;

            const pasaCategoria = !categoriaSeleccionada || cat === categoriaSeleccionada;
            const pasaBusqueda = !textoBusqueda || textoCompleto.includes(textoBusqueda);

            if (pasaCategoria && pasaBusqueda) {
                productoSelect.appendChild(opcion.cloneNode(true));
                visibles++;
            }
        });

        contadorProductos.textContent = visibles === 0
            ? 'No se encontraron productos con ese filtro.'
            : `${visibles} producto(s) encontrado(s)`;

        actualizarInfoProducto();
    }

    function actualizarInfoProducto() {
        const selected = productoSelect.options[productoSelect.selectedIndex];
        if (!selected || !selected.value) {
            infoCategoria.textContent = '-';
            infoPrecio.textContent = '0.00';
            infoStock.textContent = '0';
            totalLinea.value = 'Q 0.00';
            return;
        }
        infoCategoria.textContent = selected.dataset.categoria || '-';
        infoPrecio.textContent = formato(parseFloat(selected.dataset.precio || 0));
        infoStock.textContent = parseInt(selected.dataset.stock || 0);
        calcularLinea();
    }

    function calcularLinea() {
        const selected = productoSelect.options[productoSelect.selectedIndex];
        if (!selected || !selected.value) {
            totalLinea.value = 'Q 0.00';
            return;
        }
        const precio = parseFloat(selected.dataset.precio || 0);
        const cantidad = parseInt(cantidadInput.value) || 0;
        totalLinea.value = 'Q ' + formato(precio * cantidad);
    }

    function actualizarTotal() {
        let subtotal = carrito.reduce((sum, item) => sum + (item.precioOriginal * item.cantidad), 0);
        let total = carrito.reduce((sum, item) => sum + item.subtotal, 0);
        let descuento = subtotal - total;

        totalGeneral.textContent = formato(total);
        subtotalGeneral.textContent = formato(subtotal);
        descuentoGeneral.textContent = formato(descuento);

        bloqueAhorro.style.display = descuento > 0 ? 'block' : 'none';
        btnGuardar.disabled = carrito.length === 0;
    }

    function render() {
        tabla.innerHTML = '';

        if (carrito.length === 0) {
            tabla.innerHTML = `<tr id="filaVacia"><td colspan="7" class="text-center">No hay productos</td></tr>`;
            actualizarTotal();
            return;
        }

        carrito.forEach((item, i) => {
            const tieneRebaja = item.precioFinal < item.precioOriginal;
            tabla.innerHTML += `
                <tr>
                    <td>
                        ${item.nombreCompleto}
                        <input type="hidden" name="productos[${i}][producto_id]" value="${item.id}">
                    </td>
                    <td>${item.categoria}</td>
                    <td class="text-center">
                        ${item.cantidad}
                        <input type="hidden" name="productos[${i}][cantidad]" value="${item.cantidad}">
                    </td>
                    <td class="text-center ${tieneRebaja ? 'text-decoration-line-through text-muted' : ''}">
                        Q ${formato(item.precioOriginal)}
                    </td>
                    <td class="text-center">
                        <input type="number"
                            class="form-control form-control-sm text-center"
                            style="min-width: 110px;"
                            min="0"
                            max="${item.precioOriginal}"
                            step="0.01"
                            value="${item.precioFinal.toFixed(2)}"
                            onchange="actualizarPrecio(${i}, this.value)"
                            name="productos[${i}][precio_unitario]">
                    </td>
                    <td class="text-center fw-bold ${tieneRebaja ? 'text-success' : ''}">
                        Q ${formato(item.subtotal)}
                    </td>
                    <td class="text-center">
                        <button type="button" onclick="eliminar(${i})" class="btn btn-danger btn-sm">
                            Eliminar
                        </button>
                    </td>
                </tr>
            `;
        });

        actualizarTotal();
    }

    function actualizarPrecio(i, nuevoPrecio) {
        let precio = parseFloat(nuevoPrecio) || 0;

        if (precio < 0) {
            mostrarAlerta('El precio no puede ser negativo.');
            precio = 0;
        }

        if (precio > carrito[i].precioOriginal) {
            mostrarAlerta('El precio final no puede ser mayor al original (Q ' + formato(carrito[i].precioOriginal) + ').');
            precio = carrito[i].precioOriginal;
        } else {
            ocultarAlerta();
        }

        carrito[i].precioFinal = precio;
        carrito[i].subtotal = precio * carrito[i].cantidad;
        render();
    }

    function eliminar(i) {
        carrito.splice(i, 1);
        render();
    }

    function productoYaExiste(id) {
        return carrito.some(item => item.id == id);
    }

    document.getElementById('btnAgregar').addEventListener('click', () => {
        const selected = productoSelect.options[productoSelect.selectedIndex];

        if (!selected || !selected.value) {
            mostrarAlerta('Selecciona un producto.');
            return;
        }

        const id = selected.value;
        const nombre = selected.dataset.nombre;
        const modelo = selected.dataset.modelo || '';
        const color = selected.dataset.color || '';
        const categoria = selected.dataset.categoria || '-';
        const precio = parseFloat(selected.dataset.precio || 0);
        const stock = parseInt(selected.dataset.stock || 0);
        const cantidad = parseInt(cantidadInput.value) || 0;
        const nombreCompleto = `${nombre} - ${modelo} - ${color}`;

        if (cantidad <= 0) {
            mostrarAlerta('Ingresa una cantidad válida.');
            return;
        }
        if (cantidad > stock) {
            mostrarAlerta('La cantidad no puede ser mayor al stock disponible.');
            return;
        }
        if (productoYaExiste(id)) {
            mostrarAlerta('Ese producto ya fue agregado.');
            return;
        }

        ocultarAlerta();

        carrito.push({
            id,
            nombre,
            nombreCompleto,
            categoria,
            precioOriginal: precio,
            precioFinal: precio,
            cantidad,
            subtotal: precio * cantidad
        });

        productoSelect.value = '';
        cantidadInput.value = 1;
        infoCategoria.textContent = '-';
        infoPrecio.textContent = '0.00';
        infoStock.textContent = '0';
        totalLinea.value = 'Q 0.00';

        render();
    });

    productoSelect.addEventListener('change', actualizarInfoProducto);
    cantidadInput.addEventListener('input', calcularLinea);
    filtroCategoria.addEventListener('change', filtrarProductos);
    buscadorProducto.addEventListener('input', filtrarProductos);

    contadorProductos.textContent = `${todasLasOpciones.length} producto(s) disponibles`;
</script>

@endsection