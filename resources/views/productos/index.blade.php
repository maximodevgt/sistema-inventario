@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">📦 Lista de Productos</h2>

    <div>
        <a href="{{ route('productos.create') }}" class="btn btn-primary">
            + Nuevo producto
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('productos.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Categoría</label>
                <select name="categoria" class="form-select">
                    <option value="">Todas</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria }}" {{ request('categoria') == $categoria ? 'selected' : '' }}>
                            {{ $categoria }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label fw-bold">Buscar producto</label>
                <input type="text" name="buscar" class="form-control" value="{{ request('buscar') }}" placeholder="Ej: Bicicleta">
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-success w-100">Filtrar</button>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary w-100">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table tabla-cuadricula align-middle mb-0">
                <thead>
                    <tr>
                        <th>Categoría</th>
                        <th>Nombre</th>
                        <th>Modelo</th>
                        <th>Color</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th>Descripción</th>
                        <th>Alerta</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($productos as $producto)
                        <tr>
                            <td>{{ $producto->categoria }}</td>
                            <td class="fw-bold">{{ $producto->nombre }}</td>
                            <td>{{ $producto->modelo }}</td>
                            <td>{{ $producto->color }}</td>
                            <td>Q {{ number_format($producto->precio, 2) }}</td>
                            <td>{{ $producto->stock }}</td>
                            <td>
                                @if($producto->stock == 0)
                                    <span class="badge bg-danger">Agotado</span>
                                @elseif($producto->stock <= 2)
                                    <span class="badge bg-warning text-dark">Stock bajo</span>
                                @else
                                    <span class="badge bg-success">Activo</span>
                                @endif
                            </td>
                            <td>{{ $producto->descripcion }}</td>
                            <td>
                                @if($producto->stock == 0)
                                    <span class="badge bg-danger">Agotado</span>
                                @elseif($producto->stock <= 2)
                                    <span class="badge bg-warning text-dark">Bajo</span>
                                @else
                                    <span class="badge bg-success">Disponible</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-2">
                                    <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm w-100">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No hay productos registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .tabla-cuadricula {
        border: 2px solid #212529;
        border-collapse: collapse !important;
        background-color: white;
    }

    .tabla-cuadricula thead th {
        background-color: #212529;
        color: white;
        text-align: center;
        vertical-align: middle;
        border: 1px solid #dee2e6 !important;
        padding: 14px 10px;
        white-space: nowrap;
    }

    .tabla-cuadricula tbody td {
        border: 1px solid #cfd4da !important;
        padding: 14px 12px;
        vertical-align: middle;
        background-color: #fff;
    }

    .tabla-cuadricula tbody tr:hover td {
        background-color: #f8f9fa;
    }
</style>

@endsection