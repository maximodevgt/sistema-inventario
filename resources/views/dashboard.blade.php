@extends('layouts.app')

@section('contenido')

<div class="mb-4">
    <h2 class="fw-bold">📊 Ventas del dia</h2>
    <p class="text-muted mb-0">Consulta el resumen de ventas y el estado del inventario.</p>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card h-100" style="background-color:#2f9460; color:white;">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">Total vendido hoy</h6>
                <h3>Q {{ number_format($totalVendidoHoy, 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card h-100" style="background-color:#3578d6; color:white;">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">Ventas de hoy</h6>
                <h3>{{ $ventasHoy }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card h-100" style="background-color:#e7bc47; color:#1f2937;">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">Stock bajo</h6>
                <h3>{{ $stockBajo }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card h-100" style="background-color:#d84c61; color:white;">
            <div class="card-body text-center">
                <h6 class="text-uppercase small mb-2">Agotados</h6>
                <h3>{{ $agotados }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0" style="background-color:#eef2f7;">
    <div class="card-body">
        <h5 class="mb-3">Últimas ventas</h5>

        <div class="table-responsive">
            <table class="table align-middle mb-0" style="border:2px solid #232a34; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="text-align:center; border:1px solid #c7d0db; padding:14px 10px;">Venta</th>
                        <th style="text-align:center; border:1px solid #c7d0db; padding:14px 10px;">Productos</th>
                        <th style="text-align:center; border:1px solid #c7d0db; padding:14px 10px;">Cantidad total</th>
                        <th style="text-align:center; border:1px solid #c7d0db; padding:14px 10px;">Total</th>
                        <th style="text-align:center; border:1px solid #c7d0db; padding:14px 10px;">Fecha</th>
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
                                    <div class="mb-1">
                                        <span class="badge" style="background-color:#7b8794;">
                                            {{ $detalle->producto->nombre ?? 'Producto eliminado' }}
                                        </span>
                                        ({{ $detalle->cantidad }} x Q {{ number_format($detalle->precio_unitario, 2) }})
                                        = <strong>Q {{ number_format($detalle->subtotal, 2) }}</strong>
                                    </div>
                                @endforeach
                            </td>

                            <td style="border:1px solid #c7d0db; padding:12px; text-align:center;">
                                {{ $venta->detalles->sum('cantidad') }}
                            </td>

                            <td style="border:1px solid #c7d0db; padding:12px; text-align:center;" class="fw-bold text-success">
                                Q {{ number_format($venta->total, 2) }}
                            </td>

                            <td style="border:1px solid #c7d0db; padding:12px;">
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
                                No hay ventas registradas
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection