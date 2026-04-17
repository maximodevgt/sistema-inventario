@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">💰 Historial de Ventas</h2>

    <div class="d-flex gap-2">
        <a href="{{ route('ventas.create') }}" class="btn btn-primary">
            + Nueva venta
        </a>

        <a href="{{ route('ventas.cierre') }}" class="btn btn-warning">
            📊 Cierre diario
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
        <form method="GET" action="{{ route('ventas.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Fecha inicio</label>
                <input type="date" name="inicio" class="form-control" value="{{ request('inicio') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Fecha fin</label>
                <input type="date" name="fin" class="form-control" value="{{ request('fin') }}">
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-success w-100">Filtrar</button>
                <a href="{{ route('ventas.index') }}" class="btn btn-secondary w-100">Hoy</a>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">
                    {{ request('inicio') || request('fin') ? 'Total filtrado' : 'Total vendido hoy' }}
                </h6>
                <h3>Q {{ number_format($ventas->sum('total'), 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-primary text-white shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">
                    {{ request('inicio') || request('fin') ? 'Ventas filtradas' : 'Ventas de hoy' }}
                </h6>
                <h3>{{ $ventas->count() }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-dark shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">
                    {{ request('inicio') || request('fin') ? 'Productos filtrados' : 'Productos vendidos hoy' }}
                </h6>
                <h3>{{ $ventas->sum(fn($venta) => $venta->detalles->sum('cantidad')) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table tabla-cuadricula align-middle mb-0">
                <thead>
                    <tr>
                        <th>Venta</th>
                        <th>Productos</th>
                        <th class="text-center">Cantidad total</th>
                        <th class="text-center">Total</th>
                        <th>Fecha</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ventas as $venta)
                        <tr>
                            <td class="fw-bold">#{{ $venta->id }}</td>

                            <td>
                                @foreach($venta->detalles as $detalle)
                                    @php
                                        $producto = $detalle->producto;
                                        $nombreCompleto = $producto 
                                            ? "{$producto->nombre} - {$producto->modelo} - {$producto->color}"
                                            : 'Producto eliminado';
                                        $precioOriginal = $producto ? (float)$producto->precio : 0;
                                        $precioFinal = (float)$detalle->precio_unitario;
                                        $tieneDescuento = $producto && $precioFinal < $precioOriginal;
                                        $descuento = $tieneDescuento ? ($precioOriginal - $precioFinal) * $detalle->cantidad : 0;
                                    @endphp
                                    <div class="mb-2">
                                        <strong>{{ $nombreCompleto }}</strong><br>
                                        <small class="text-muted">Cantidad: {{ $detalle->cantidad }}</small>
                                        @if($tieneDescuento)
                                            <br>
                                            <small class="text-muted text-decoration-line-through">
                                                Precio: Q {{ number_format($precioOriginal, 2) }}
                                            </small>
                                            <br>
                                            <small class="text-danger">
                                                Descuento aplicado: -Q {{ number_format($descuento, 2) }}
                                            </small>
                                            <br>
                                            <small class="text-success fw-bold">
                                                Total: Q {{ number_format($detalle->subtotal, 2) }}
                                            </small>
                                        @else
                                            <br>
                                            <small class="text-muted">
                                                Precio: Q {{ number_format($precioFinal, 2) }} × {{ $detalle->cantidad }}
                                                = <strong>Q {{ number_format($detalle->subtotal, 2) }}</strong>
                                            </small>
                                        @endif
                                    </div>
                                @endforeach
                            </td>

                            <td class="text-center">
                                {{ $venta->detalles->sum('cantidad') }}
                            </td>

                            <td class="fw-bold text-success fs-5 text-center">
                                Q {{ number_format($venta->total, 2) }}
                            </td>

                            <td>
                                {{ $venta->created_at->timezone('America/Guatemala')->format('d/m/Y') }}
                                <br>
                                <small class="text-muted">
                                    {{ $venta->created_at->timezone('America/Guatemala')->format('h:i A') }}
                                </small>
                            </td>

                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('ventas.ticket', $venta->id) }}" 
                                       class="btn btn-sm btn-info text-white"
                                       title="Ver ticket">
                                        👁️
                                    </a>
                                    <a href="{{ route('ventas.ticket.pdf', $venta->id) }}" 
                                       class="btn btn-sm btn-danger"
                                       title="Descargar PDF">
                                        📄
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                {{ request('inicio') || request('fin') ? 'No hay ventas para ese filtro' : 'No hay ventas hoy' }}
                            </td>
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
        border: 1px solid #dee2e6 !important;
        padding: 14px 10px;
        white-space: nowrap;
        vertical-align: middle;
    }

    .tabla-cuadricula tbody td {
        border: 1px solid #cfd4da !important;
        padding: 12px;
        vertical-align: middle;
        background-color: #fff;
    }

    .tabla-cuadricula tbody tr:hover td {
        background-color: #f8f9fa;
    }
</style>

@endsection