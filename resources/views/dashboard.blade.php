@extends('layouts.app')

@section('contenido')

<div class="mb-4">
    <h2 class="fw-bold">📊 Ventas del día</h2>
    <p class="text-muted mb-0">
        {{ $hoy->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
    </p>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card h-100" style="background-color:#2f9460; color:white;">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">Total vendido hoy</h6>
                <h3>Q {{ number_format($totalVendidoHoy, 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100" style="background-color:#3578d6; color:white;">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">Ventas de hoy</h6>
                <h3>{{ $ventasHoy }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 clickeable-card" 
             style="background-color:#e7bc47; color:#1f2937; cursor: pointer;"
             data-bs-toggle="modal" 
             data-bs-target="#modalStockBajo"
             title="Haz clic para ver productos con stock bajo">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">Stock bajo</h6>
                <h3>{{ $stockBajo }}</h3>
                @if($stockBajo > 0)
                    <small class="d-block mt-2">👆 Clic para ver detalles</small>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0" style="background-color:#eef2f7;">
    <div class="card-body">
        <h5 class="mb-3">Últimas ventas de hoy</h5>

        <div class="table-responsive">
            <table class="table align-middle mb-0" style="border:2px solid #232a34; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="text-align:center; border:1px solid #c7d0db; padding:14px 10px;">Venta</th>
                        <th style="text-align:center; border:1px solid #c7d0db; padding:14px 10px;">Productos</th>
                        <th style="text-align:center; border:1px solid #c7d0db; padding:14px 10px;">Cantidad total</th>
                        <th style="text-align:center; border:1px solid #c7d0db; padding:14px 10px;">Total</th>
                        <th style="text-align:center; border:1px solid #c7d0db; padding:14px 10px;">Fecha y Hora</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ultimasVentas as $venta)
                        <tr>
                            <td style="border:1px solid #c7d0db; padding:12px;" class="fw-bold">
                                #{{ $venta->id }}
                            </td>

                            <td style="border:1px solid #c7d0db; padding:12px;">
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
                                        <span class="badge" style="background-color:#7b8794;">
                                            {{ $nombreCompleto }}
                                        </span>
                                        <br>
                                        <small class="text-muted">Cantidad: {{ $detalle->cantidad }}</small>
                                        @if($tieneDescuento)
                                            <br>
                                            <small class="text-muted text-decoration-line-through">
                                                Precio: Q {{ number_format($precioOriginal, 2) }}
                                            </small>
                                            <br>
                                            <small class="text-muted">
                                                Descuento: -Q {{ number_format($descuento, 2) }}
                                            </small>
                                            <br>
                                            <small class="text-success fw-bold">
                                                Total: Q {{ number_format($detalle->subtotal, 2) }}
                                            </small>
                                        @else
                                            <br>
                                            <small class="text-muted">
                                                Q {{ number_format($precioFinal, 2) }} × {{ $detalle->cantidad }}
                                                = <strong>Q {{ number_format($detalle->subtotal, 2) }}</strong>
                                            </small>
                                        @endif
                                    </div>
                                @endforeach
                            </td>

                            <td style="border:1px solid #c7d0db; padding:12px; text-align:center;">
                                {{ $venta->detalles->sum('cantidad') }}
                            </td>

                            <td style="border:1px solid #c7d0db; padding:12px; text-align:center;" class="fw-bold text-success">
                                Q {{ number_format($venta->total, 2) }}
                            </td>

                            <td style="border:1px solid #c7d0db; padding:12px; text-align:center;">
                                {{ $venta->created_at->timezone('America/Guatemala')->format('d/m/Y') }}
                                <br>
                                <small class="text-muted">
                                    {{ $venta->created_at->timezone('America/Guatemala')->format('h:i A') }}
                                </small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="border:1px solid #c7d0db; padding:12px; text-align:center;">
                                No hay ventas hoy
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL: Productos con stock bajo --}}
<div class="modal fade" id="modalStockBajo" tabindex="-1" aria-labelledby="modalStockBajoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="modalStockBajoLabel">
                    ⚠️ Productos con Stock Bajo
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @php
                    $productosBajoStock = \App\Models\Producto::where('stock', '>', 0)
                        ->where('stock', '<=', 2)
                        ->orderBy('stock', 'asc')
                        ->get();
                @endphp

                @if($productosBajoStock->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Stock</th>
                                    <th class="text-center">Precio</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productosBajoStock as $producto)
                                    <tr>
                                        <td>
                                            <strong>{{ $producto->nombre }} - {{ $producto->modelo }} - {{ $producto->color }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $producto->categoria }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $producto->stock == 1 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                                {{ $producto->stock }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            Q {{ number_format($producto->precio, 2) }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('productos.edit', $producto->id) }}" 
                                               class="btn btn-sm btn-primary"
                                               title="Editar producto">
                                                ✏️ Editar
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-success text-center">
                        ✅ ¡Todo bien! No hay productos con stock bajo.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <a href="{{ route('productos.index') }}" class="btn btn-primary">
                    Ver todos los productos
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .clickeable-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .clickeable-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }
</style>

@endsection