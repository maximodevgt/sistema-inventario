@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">📅 Reporte de Ventas por Fecha</h2>

    <div class="d-flex gap-2">
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
            📋 Historial
        </a>

        <a href="{{ route('ventas.cierre') }}" class="btn btn-warning">
            📊 Cierre diario
        </a>

        <a href="{{ route('ventas.reporte.pdf', ['fecha' => $fecha]) }}" class="btn btn-danger">
            📄 Descargar PDF
        </a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('ventas.reporte') }}" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label for="fecha" class="form-label fw-bold">Selecciona la fecha</label>
                <input type="date" name="fecha" id="fecha" class="form-control" value="{{ $fecha }}" required>
            </div>

            <div class="col-md-6 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Buscar</button>
                <a href="{{ route('ventas.reporte') }}" class="btn btn-secondary w-100">Hoy</a>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">Total vendido</h6>
                <h3>Q {{ number_format($totalVentas, 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-primary text-white shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">Productos vendidos</h6>
                <h3>{{ $cantidadProductos }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-dark shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">Número de ventas</h6>
                <h3>{{ $numeroVentas }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">
            Ventas del {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
        </h5>

        <div class="table-responsive">
            <table class="table tabla-cuadricula align-middle mb-0">
                <thead>
                    <tr>
                        <th>Venta</th>
                        <th>Productos</th>
                        <th class="text-center">Cantidad total</th>
                        <th class="text-center">Total</th>
                        <th>Fecha</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ventas as $venta)
                        <tr>
                            <td class="fw-bold">#{{ $venta->id }}</td>
                            <td>
                                @foreach($venta->detalles as $detalle)
                                    <div>
                                        {{ $detalle->producto->nombre ?? 'Producto eliminado' }}
                                        — {{ $detalle->cantidad }} x Q {{ number_format($detalle->precio_unitario, 2) }}
                                    </div>
                                @endforeach
                            </td>
                            <td class="text-center">{{ $venta->detalles->sum('cantidad') }}</td>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">No hay ventas para esta fecha</td>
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