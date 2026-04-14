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
                        <div class="col-md-5">
                            <label class="form-label fw-bold">Producto</label>
                            <select id="producto_id" class="form-select">
                                <option value="">Seleccione un producto</option>
                                @foreach($productos as $producto)
                                    <option
                                        value="{{ $producto->id }}"
                                        data-nombre="{{ $producto->nombre }}"
                                        data-categoria="{{ $producto->categoria }}"
                                        data-precio="{{ $producto->precio }}"
                                        data-stock="{{ $producto->stock }}"
                                    >
                                        {{ $producto->nombre }}
                                    </option>
                                @endforeach
                            </select>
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
                                    <th class="text-center">Precio</th>
                                    <th class="text-center">Subtotal</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="filaVacia">
                                    <td colspan="6" class="text-center">No hay productos</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mb-4 text-end">
                        <h3 class="fw-bold text-success">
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
    const btnGuardar = document.getElementById('btnGuardarVenta');
    const alertaLinea = document.getElementById('alertaLinea');

    const infoCategoria = document.getElementById('infoCategoria');
    const infoPrecio = document.getElementById('infoPrecio');
    const infoStock = document.getElementById('infoStock');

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

    function actualizarInfoProducto() {
        const selected = productoSelect.options[productoSelect.selectedIndex];

        if (!selected.value) {
            infoCategoria.textContent = '-';
            infoPrecio.textContent = '0.00';
            infoStock.textContent = '0';
            totalLinea.value = 'Q 0.00';
            return;
        }

        const categoria = selected.dataset.categoria || '-';
        const precio = parseFloat(selected.dataset.precio || 0);
        const stock = parseInt(selected.dataset.stock || 0);

        infoCategoria.textContent = categoria;
        infoPrecio.textContent = formato(precio);
        infoStock.textContent = stock;

        calcularLinea();
    }

    function calcularLinea() {
        const selected = productoSelect.options[productoSelect.selectedIndex];

        if (!selected.value) {
            totalLinea.value = 'Q 0.00';
            return;
        }

        const precio = parseFloat(selected.dataset.precio || 0);
        const cantidad = parseInt(cantidadInput.value) || 0;
        const total = precio * cantidad;

        totalLinea.value = 'Q ' + formato(total);
    }

    function actualizarTotal() {
        let total = carrito.reduce((sum, item) => sum + item.subtotal, 0);
        totalGeneral.textContent = formato(total);
        btnGuardar.disabled = carrito.length === 0;
    }

    function render() {
        tabla.innerHTML = '';

        if (carrito.length === 0) {
            tabla.innerHTML = `
                <tr id="filaVacia">
                    <td colspan="6" class="text-center">No hay productos</td>
                </tr>
            `;
            actualizarTotal();
            return;
        }

        carrito.forEach((item, i) => {
            tabla.innerHTML += `
                <tr>
                    <td>
                        ${item.nombre}
                        <input type="hidden" name="productos[${i}][producto_id]" value="${item.id}">
                    </td>
                    <td>${item.categoria}</td>
                    <td class="text-center">
                        ${item.cantidad}
                        <input type="hidden" name="productos[${i}][cantidad]" value="${item.cantidad}">
                    </td>
                    <td class="text-center">Q ${formato(item.precio)}</td>
                    <td class="text-center fw-bold">Q ${formato(item.subtotal)}</td>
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

    function eliminar(i) {
        carrito.splice(i, 1);
        render();
    }

    function productoYaExiste(id) {
        return carrito.some(item => item.id == id);
    }

    document.getElementById('btnAgregar').addEventListener('click', () => {
        const selected = productoSelect.options[productoSelect.selectedIndex];

        if (!selected.value) {
            mostrarAlerta('Selecciona un producto.');
            return;
        }

        const id = selected.value;
        const nombre = selected.dataset.nombre;
        const categoria = selected.dataset.categoria || '-';
        const precio = parseFloat(selected.dataset.precio || 0);
        const stock = parseInt(selected.dataset.stock || 0);
        const cantidad = parseInt(cantidadInput.value) || 0;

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
            categoria,
            precio,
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
</script>

@endsection